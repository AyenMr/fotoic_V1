<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Papar Borang Log Masuk Admin
    public function showLoginForm()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // Proses Log Masuk Admin
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cari admin mengikut emel dan password
        $admin = DB::table('admins')
                    ->where('email', $request->email)
                    ->where('password', $request->password)
                    ->first();

        if ($admin) {
            // Simpan sesi log masuk (Sertakan admin_role)
            session([
                'admin_id'    => $admin->id,
                'admin_name'  => $admin->name,
                'admin_email' => $admin->email,
                'admin_role'  => $admin->role ?? 'admin',
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali, ' . $admin->name);
        }

        return redirect()->back()->with('error', 'Emel atau katalaluan salah! Sila cuba lagi.');
    }

    // Log Keluar Admin
    public function logout()
    {
        session()->forget(['admin_id', 'admin_name', 'admin_email', 'admin_role']);
        session()->flush();
        return redirect()->route('admin.login')->with('success', 'Anda telah berjaya log keluar.');
    }

    // 1. Halaman Dashboard (Statistik Dinamik & Real-Time)
    public function dashboard()
    {
        $newApplications = Application::where('status', 'PENDING_PAYMENT')->count();
        $processingApplications = Application::whereIn('status', ['PAID', 'PROCESSING'])->count();
        $completedApplications = Application::whereIn('status', ['COMPLETED', 'READY_FOR_COLLECTION', 'DISPATCHED'])->count();
        $totalApplications = Application::count();

        $recentApplications = Application::latest()->take(5)->get();
        $auditLogs = AuditLog::latest()->take(10)->get();

        // KIRA DATA REAL-TIME UNTUK 7 HARI TERAKHIR
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[] = Application::whereDate('created_at', $date->toDateString())->count();
        }

        return view('admin.dashboard', compact(
            'newApplications',
            'processingApplications',
            'completedApplications',
            'totalApplications',
            'recentApplications',
            'auditLogs',
            'chartLabels',
            'chartData'
        ));
    }

    // 2. Halaman Senarai Permohonan
    public function index(Request $request)
    {
        $query = Application::select([
            'id', 'reference_no', 'applicant_name', 'applicant_ic', 
            'applicant_email', 'status', 'application_type', 'created_at'
        ]);

        if ($request->filled('uid')) {
            $query->where('reference_no', 'LIKE', '%' . $request->uid . '%');
        }
        if ($request->filled('nama')) {
            $query->where('applicant_name', 'LIKE', '%' . $request->nama . '%');
        }
        if ($request->filled('ic')) {
            $query->where('applicant_ic', 'LIKE', '%' . $request->ic . '%');
        }
        if ($request->filled('email')) {
            $query->where('applicant_email', 'LIKE', '%' . $request->email . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('siri')) {
            $query->where('application_type', $request->siri);
        }
        if ($request->filled('tarikh')) {
            $query->whereDate('created_at', $request->tarikh);
        }

        $perPage = $request->input('entries', 25);
        $applications = $query->latest()->paginate($perPage)->appends($request->all());

        return view('admin.applications', compact('applications'));
    }

    // 3. Papar Halaman Butiran Permohonan
    public function show($id)
    {
        $application = Application::with('familyMembers')->findOrFail($id);
        $officers = DB::table('admins')->pluck('name');

        return view('admin.show', compact('application', 'officers'));
    }

    // 4. Kemaskini Status, Pegawai Bertugas & Rekod Jejak Audit Automatik
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required',
            'tracking_number' => 'nullable|string',
            'supervisor_officer' => 'nullable|string',
            'verification_officer' => 'nullable|string',
            'dispatch_officer' => 'nullable|string',
        ]);

        $app = Application::findOrFail($id);
        $oldStatus = $app->status;
        $newStatus = $request->status;
        $adminName = session('admin_name', 'Pentadbir JPN');

        $app->update([
            'status' => $newStatus,
            'tracking_number' => $request->tracking_number,
            'supervisor_officer' => $request->supervisor_officer,
            'verification_officer' => $request->verification_officer,
            'dispatch_officer' => $request->dispatch_officer,
            'status_updated_at' => now(),
        ]);

        if ($oldStatus !== $newStatus) {
            AuditLog::create([
                'user_name'    => $adminName,
                'reference_no' => $app->reference_no,
                'action'       => 'TUKAR_STATUS',
                'description'  => "Admin [{$adminName}] telah mengubah status {$app->reference_no} daripada {$oldStatus} kepada {$newStatus} pada " . date('d/m/Y h:i A'),
            ]);
        }

        return redirect()->back()->with('success', 'Maklumat permohonan ' . $app->reference_no . ' berjaya dikemaskini!');
    }

    // 5. Cetak Permohonan Yang Dipilih (Bulk Print Format Rasmi)
    public function printSelected(Request $request)
    {
        $ids = $request->input('selected_ids');

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Sila pilih sekurang-kurangnya satu permohonan untuk dicetak.');
        }

        $applications = Application::with('familyMembers')->whereIn('id', $ids)->get();

        return view('admin.print_bulk', compact('applications'));
    }

    // 6. Eksport Senarai Penghantaran Pos / Laporan ke CSV/Excel
    public function exportPosCsv(Request $request)
    {
        $applications = Application::where('collection_type', '!=', 'HQ')
            ->whereIn('status', ['PAID', 'PROCESSING', 'DISPATCHED'])
            ->latest()
            ->get();

        $fileName = 'Senarai_Pos_FotoIC_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'No Rujukan', 
            'Nama Penerima', 
            'No KPT Penerima', 
            'No Telefon', 
            'Emel', 
            'Alamat Penghantaran', 
            'Poskod', 
            'Negeri', 
            'Zon Pos', 
            'No Tracking', 
            'Status'
        ];

        $callback = function() use($applications, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($applications as $app) {
                fputcsv($file, [
                    $app->reference_no,
                    strtoupper($app->collector_name ?? $app->applicant_name),
                    $app->collector_ic ?? $app->applicant_ic,
                    $app->collector_phone ?? $app->applicant_phone,
                    $app->collector_email ?? $app->applicant_email,
                    str_replace(["\r", "\n"], ' ', $app->shipping_address ?? '-'),
                    $app->postcode ?? '-',
                    strtoupper($app->state ?? '-'),
                    $app->collection_type,
                    $app->tracking_number ?? 'BELUM DIBEKALKAN',
                    $app->status
                ]);
            }

            fclose($file);
        };

        AuditLog::create([
            'user_name'    => session('admin_name', 'Pentadbir JPN'),
            'reference_no' => 'EKSPORT-CSV',
            'action'       => 'EKSPORT_DATA',
            'description'  => "Admin [" . session('admin_name', 'Pentadbir JPN') . "] telah memuat turun laporan CSV Senarai Pos pada " . date('d/m/Y h:i A'),
        ]);

        return response()->stream($callback, 200, $headers);
    }

    // 7. Papar Halaman Utama Tetapan Sistem
    public function settingsIndex()
    {
        $totalAdmins = DB::table('admins')->count();
        return view('admin.settings_index', compact('totalAdmins'));
    }

    // 8. Papar Halaman Pengurusan Pengguna & Peranan
    public function userManagement()
    {
        $users = DB::table('admins')->latest()->get();
        return view('admin.settings_users', compact('users'));
    }

    // 9. Tambah Pegawai/Admin Baharu (Hanya Super Admin)
    public function storeUser(Request $request)
    {
        if (session('admin_role') !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses Dipertanyakan: Hanya Super Admin dibenarkan menambah pegawai baharu.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'role'     => 'required|string',
            'password' => 'required|min:6',
        ]);

        DB::table('admins')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'password'   => $request->password,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::create([
            'user_name'    => session('admin_name', 'Pentadbir JPN'),
            'reference_no' => 'PENGURUSAN-ADMIN',
            'action'       => 'TAMBAH_ADMIN',
            'description'  => "Super Admin [" . session('admin_name') . "] menambah akaun pegawai baharu: {$request->name} ({$request->role})",
        ]);

        return redirect()->back()->with('success', 'Akaun pegawai/admin berjaya ditambah!');
    }

    // 10. Kemaskini Profil / Peranan Admin (Hanya Super Admin)
    public function updateUser(Request $request, $id)
    {
        if (session('admin_role') !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses Dipertanyakan: Hanya Super Admin dibenarkan mengemaskini maklumat pegawai.');
        }

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'role'  => 'required|string',
        ]);

        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        DB::table('admins')->where('id', $id)->update($data);

        AuditLog::create([
            'user_name'    => session('admin_name', 'Pentadbir JPN'),
            'reference_no' => 'PENGURUSAN-ADMIN',
            'action'       => 'KEMASKINI_ADMIN',
            'description'  => "Super Admin [" . session('admin_name') . "] mengemaskini akaun pegawai: {$request->name}",
        ]);

        return redirect()->back()->with('success', 'Maklumat akaun berjaya dikemaskini!');
    }

    // 11. Padam Akaun Admin (Hanya Super Admin)
    public function deleteUser($id)
    {
        if (session('admin_role') !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses Dipertanyakan: Hanya Super Admin dibenarkan memadam akaun pegawai.');
        }

        if ($id == session('admin_id')) {
            return redirect()->back()->with('error', 'Anda tidak boleh memadam akaun anda sendiri yang sedang digunakan!');
        }

        $user = DB::table('admins')->where('id', $id)->first();
        DB::table('admins')->where('id', $id)->delete();

        AuditLog::create([
            'user_name'    => session('admin_name', 'Pentadbir JPN'),
            'reference_no' => 'PENGURUSAN-ADMIN',
            'action'       => 'PADAM_ADMIN',
            'description'  => "Super Admin [" . session('admin_name') . "] memadam akaun pegawai: {$user->name}",
        ]);

        return redirect()->back()->with('success', 'Akaun pegawai berjaya dipadam!');
    }

    // 12. Papar Halaman Profil & Katalaluan (Boleh Akses Semua Admin)
    public function profileIndex()
    {
        $admin = DB::table('admins')->where('id', session('admin_id'))->first();
        return view('admin.settings_profile', compact('admin'));
    }

    // 13. Kemaskini Profil & Katalaluan Diri
    public function updateProfile(Request $request)
    {
        $adminId = session('admin_id');

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $adminId,
        ]);

        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = $request->password;
        }

        DB::table('admins')->where('id', $adminId)->update($data);

        // Kemaskini data sesi semasa
        session([
            'admin_name'  => $request->name,
            'admin_email' => $request->email,
        ]);

        AuditLog::create([
            'user_name'    => session('admin_name'),
            'reference_no' => 'PROFIL-ADMIN',
            'action'       => 'KEMASKINI_PROFIL',
            'description'  => "Pegawai [" . session('admin_name') . "] mengemaskini maklumat profil/katalaluan diri.",
        ]);

        return redirect()->back()->with('success', 'Profil dan katalaluan anda berjaya dikemaskini!');
    }

    // 14. Papar Halaman Tetapan Yuran & Pos (Hanya Super Admin)
    public function feesIndex()
    {
        if (session('admin_role') !== 'super_admin') {
            return redirect()->route('admin.settings.index')->with('error', 'Akses Dipertanyakan: Hanya Super Admin dibenarkan menguruskan yuran.');
        }

        // Ambil semua tetapan dari database (default jika belum ada)
        $settings = DB::table('settings')->pluck('value', 'key');

        return view('admin.settings_fees', compact('settings'));
    }

    // 15. Kemaskini Tetapan Yuran & Pos ke Database (Hanya Super Admin)
    public function updateFees(Request $request)
    {
        if (session('admin_role') !== 'super_admin') {
            return redirect()->back()->with('error', 'Akses Dipertanyakan: Hanya Super Admin dibenarkan.');
        }

        $request->validate([
            'fee_individual'    => 'required|numeric|min:0',
            'fee_family'        => 'required|numeric|min:0',
            'postage_peninsula' => 'required|numeric|min:0',
            'postage_east'      => 'required|numeric|min:0',
        ]);

        $keys = ['fee_individual', 'fee_family', 'postage_peninsula', 'postage_east'];

        foreach ($keys as $key) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $request->input($key), 'updated_at' => now()]
            );
        }

        AuditLog::create([
            'user_name'    => session('admin_name'),
            'reference_no' => 'YURAN-SISTEM',
            'action'       => 'KEMASKINI_YURAN',
            'description'  => "Super Admin [" . session('admin_name') . "] mengemaskini tetapan yuran (Individu: RM{$request->fee_individual}, Keluarga: RM{$request->fee_family}).",
        ]);

        return redirect()->back()->with('success', 'Tetapan yuran dan cas pos berjaya dikemaskini dan dikuatkuasakan!');
    }
}