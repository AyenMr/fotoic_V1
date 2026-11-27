<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value')->nullable();
            $table->timestamps();
        });

        // Masukkan nilai lalai kadar yuran
        DB::table('settings')->insert([
            ['key' => 'fee_individual', 'value' => '10.00', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'fee_family', 'value' => '30.00', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'postage_peninsula', 'value' => '10.00', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'postage_east', 'value' => '15.00', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};