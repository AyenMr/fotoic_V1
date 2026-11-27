<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    // 1. Papar Borang Permohonan
    public function create()
    {
        return view('applications.create');
    }

    // 2. Simpan Data Permohonan (Yuran Dinamik Dari Database Settings)
    public function store(Request $request)
    {
        // Validasi Asas
        $validated = $request->validate([
            'application_type' => 'required|in:INDIVIDUAL,FAMILY',
            'target_name'      => 'required_if:application_type,INDIVIDUAL|nullable|string|max:255',
            'target_ic'        => 'required_if:application_type,INDIVIDUAL|nullable|string|max:20',
            'applicant_name'   => 'required|string|max:255',
            'applicant_ic'     => 'required|string|max:20',
            'applicant_phone'  => 'required|string|max:20',
            'applicant_email'  => 'required|email|max:100',
            'collection_type'  => 'required|in:HQ,POST_SEMENANJUNG,POST_SABAH_SARAWAK',
            'shipping_address' => 'required_if:collection_type,POST_SEMENANJUNG,POST_SABAH_SARAWAK',
            'postcode'         => 'required_if:collection_type,POST_SEMENANJUNG,POST_SABAH_SARAWAK',
            'state'            => 'required_if:collection_type,POST_SEMENANJUNG,POST_SABAH_SARAWAK',
        ]);

        // 1. AMBIL KADAR TERKINI DARI DATABASE SETTINGS (DILUAR HARUAN/STATIK)
        $feeIndividual    = (float) (DB::table('settings')->where('key', 'fee_individual')->value('value') ?? 75.00);
        $feeFamily        = (float) (DB::table('settings')->where('key', 'fee_family')->value('value') ?? 160.00);
        $postagePeninsula = (float) (DB::table('settings')->where('key', 'postage_peninsula')->value('value') ?? 10.00);
        $postageEast      = (float) (DB::table('settings')->where('key', 'postage_east')->value('value') ?? 30.00);

        // 2. LOGIK PENGIRAAN HARGA DINAMIK
        $basePrice = ($request->application_type === 'INDIVIDUAL') ? $feeIndividual : $feeFamily;
        
        $shippingFee = 0.00;
        if ($request->collection_type === 'POST_SEMENANJUNG') {
            $shippingFee = $postagePeninsula;
        } elseif ($request->collection_type === 'POST_SABAH_SARAWAK') {
            $shippingFee = $postageEast;
        }

        $totalAmount = $basePrice + $shippingFee;

        $application = null;

        // Transaction untuk simpan data
        DB::transaction(function () use ($request, $basePrice, $shippingFee, $totalAmount, &$application) {
            
            // Simpan Permohonan Utama
            $application = Application::create([
                'application_type' => $request->application_type,
                
                // AUTO UPPERCASE UNTUK NAMA & ALAMAT
                'target_name'      => ($request->application_type === 'INDIVIDUAL' && $request->target_name) ? Str::upper($request->target_name) : null,
                'target_ic'        => ($request->application_type === 'INDIVIDUAL' && $request->target_ic) ? Str::upper($request->target_ic) : null,
                'applicant_name'   => Str::upper($request->applicant_name),
                'applicant_ic'     => Str::upper($request->applicant_ic),
                'applicant_phone'  => Str::upper($request->applicant_phone),
                
                // EMEL KEKAL TEPAT SEPERTI YANG DIISI OLEH PEMOHON
                'applicant_email'  => $request->applicant_email,
                
                'collection_type'  => $request->collection_type,
                'shipping_address' => $request->shipping_address ? Str::upper($request->shipping_address) : null,
                'postcode'         => $request->postcode ? Str::upper($request->postcode) : null,
                'state'            => $request->state ? Str::upper($request->state) : null,
                
                'base_price'       => $basePrice,
                'shipping_fee'     => $shippingFee,
                'total_amount'     => $totalAmount,
                'status'           => 'PENDING_PAYMENT',
            ]);

            // Simpan Ahli Keluarga (Jika Siri Keluarga)
            if ($request->application_type === 'FAMILY' && $request->has('family_members')) {
                foreach ($request->family_members as $member) {
                    if (!empty($member['full_name']) && !empty($member['ic_number'])) {
                        FamilyMember::create([
                            'application_id' => $application->id,
                            'full_name'      => Str::upper($member['full_name']),
                            'ic_number'      => Str::upper($member['ic_number']),
                            'relationship'   => Str::upper($member['relationship'] ?? 'LAIN-LAIN'),
                        ]);
                    }
                }
            }
        });

        // Bawa pemohon ke halaman ringkasan bayaran
        return redirect()->route('applications.summary', $application->reference_no);
    }

    // 3. Papar Halaman Ringkasan & QR Payment
    public function summary($reference_no)
    {
        $application = Application::with('familyMembers')->where('reference_no', $reference_no)->firstOrFail();
        return view('applications.summary', compact('application'));
    }

    // Papar Halaman Carian Semakan Status
    public function showCheckStatusForm()
    {
        return view('applications.check_status');
    }

    // Proses Carian Semakan Status
    public function processCheckStatus(Request $request)
    {
        $request->validate([
            'search_query' => 'required|string',
        ], [
            'search_query.required' => 'Sila masukkan No. Rujukan atau No. Kad Pengenalan anda.',
        ]);

        $query = trim($request->search_query);

        // Cari mengikut No. Rujukan ATAU No. IC Pemohon
        $application = Application::with('familyMembers')
            ->where('reference_no', $query)
            ->orWhere('applicant_ic', $query)
            ->latest()
            ->first();

        if (!$application) {
            return redirect()->back()->with('error', 'Tiada rekod permohonan dijumpai untuk: ' . $query);
        }

        return view('applications.check_status', compact('application'));
    }
}