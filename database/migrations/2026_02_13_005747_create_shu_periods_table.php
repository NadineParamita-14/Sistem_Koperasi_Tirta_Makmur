<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shu_periods', function (Blueprint $table) {
            $table->id();
            $table->year('tahun'); 
            
            // 1. Input Utama Admin
            $table->decimal('total_shu_setahun', 15, 2);      // Contoh: 45.900.000
            $table->decimal('total_jasa_simpanan_all', 15, 2); // Contoh: 1.923.890.000
            $table->decimal('total_jasa_pinjaman_all', 15, 2); // Contoh: 348.080.000
            
            // 2. Hasil Perhitungan Otomatis (Koefisien)
            // Menggunakan decimal(14, 10) agar bisa menyimpan 0,0263732475
            $table->decimal('koefisien_simpanan', 14, 10)->default(0);
            $table->decimal('koefisien_pinjaman', 14, 10)->default(0);

            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shu_periods');
    }
};
