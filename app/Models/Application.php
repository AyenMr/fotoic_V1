<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Application extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Hubungan 1 Permohonan ke Banyak Ahli Keluarga
    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class);
    }

    // Auto-generate No. Rujukan Unik berdasarkan Tarikh Daftar
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Ambil tarikh hari ini mengikut format YYYYMMDD (Contoh: 20260907)
            $datePrefix = date('Ymd');
            
            // Jana 6 aksara rawak unik (Contoh: A8K9L2)
            $randomString = strtoupper(Str::random(6));
            
            // Hasil: FOTOIC-20260907-A8K9L2
            $model->reference_no = "FOTOIC-{$datePrefix}-{$randomString}";
        });
    }
}