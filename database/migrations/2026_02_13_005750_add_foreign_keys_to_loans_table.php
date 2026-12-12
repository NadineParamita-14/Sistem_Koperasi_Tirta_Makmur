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
        Schema::table('loans', function (Blueprint $table) {
            $table->foreign(['user_id'], 'loans_ibfk_1')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['approved_by'], 'loans_ibfk_2')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
            $table->foreign(['created_by'], 'loans_ibfk_3')->references(['id'])->on('users')->onUpdate('restrict')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropForeign('loans_ibfk_1');
            $table->dropForeign('loans_ibfk_2');
            $table->dropForeign('loans_ibfk_3');
        });
    }
};
