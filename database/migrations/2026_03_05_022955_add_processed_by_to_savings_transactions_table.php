<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
            // Cek kalau processed_by belum ada, baru buat
            if (!Schema::hasColumn('savings_transactions', 'processed_by')) {
                $table->foreignId('processed_by')->nullable()->after('amount')->constrained('users')->onDelete('set null');
            }
            
            // Cek kalau notes belum ada, baru buat
            if (!Schema::hasColumn('savings_transactions', 'notes')) {
                $table->text('notes')->nullable()->after('processed_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
            //
        });
    }
};
