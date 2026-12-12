<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom baru.
     */
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Menambah kolom type (untuk Jenis Pinjaman) setelah kolom status
            $table->string('type')->nullable()->after('status');
            
            // Menambah kolom description (untuk Keterangan) setelah kolom type
            $table->text('description')->nullable()->after('type');
        });
    }

    /**
     * Batalkan migrasi (hapus kolom) jika di-rollback.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            // Menghapus kembali kolom yang ditambahkan jika migrasi dibatalkan
            $table->dropColumn(['type', 'description']);
        });
    }
};