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
        Schema::create('payment_submissions', function (Blueprint $table) {

            $table->id();

            // Relasi
            $table->foreignId('loan_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('installment_id')
                ->constrained('loan_installments')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Data Transfer
            $table->string('sender_name');

            $table->string('sender_bank');

            $table->date('transfer_date');

            // Bukti pembayaran
            $table->string('proof_photo');

            // Catatan
            $table->text('note')->nullable();

            // Status
           $table->enum('status', [

                       'pending',
                       'verified',
                       'paid',
                       'rejected'

            ])->default('pending');

            // Admin yang memverifikasi
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_submissions');
    }
};