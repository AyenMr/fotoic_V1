<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_name'); // Nama Admin/Pegawai bertugas
            $table->string('reference_no'); // No. Rujukan Permohonan
            $table->string('action'); // Jenis tindakan (contoh: Kemaskini Status)
            $table->text('description'); // Mesej penuh log audit
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};