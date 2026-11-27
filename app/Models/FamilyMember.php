<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Hubungan Balik ke Permohonan Utama
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}