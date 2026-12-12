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
        Schema::create('loans', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->index('user_id');
            $table->decimal('principal_amount', 15);
            $table->decimal('interest_rate', 5);
            $table->integer('term_months');
            $table->decimal('monthly_payment', 15)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'paid'])->nullable()->default('pending');
            $table->decimal('remaining_balance', 15)->nullable();
            $table->unsignedBigInteger('approved_by')->nullable()->index('approved_by');
            $table->dateTime('approved_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable()->index('created_by');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->useCurrentOnUpdate()->nullable()->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
