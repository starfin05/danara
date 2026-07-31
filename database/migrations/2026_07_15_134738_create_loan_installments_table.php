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
        Schema::create('loan_installments', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relasi ke Pinjaman
            |--------------------------------------------------------------------------
            */
            $table->foreignId('loan_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Nomor Cicilan
            |--------------------------------------------------------------------------
            */
            $table->integer('installment_number');

            /*
            |--------------------------------------------------------------------------
            | Nominal Cicilan
            |--------------------------------------------------------------------------
            */
            $table->decimal('amount', 15, 2);

            /*
            |--------------------------------------------------------------------------
            | Jatuh Tempo
            |--------------------------------------------------------------------------
            */
            $table->date('due_date');

            /*
            |--------------------------------------------------------------------------
            | Status Cicilan
            |--------------------------------------------------------------------------
            | pending = belum dibayar
            | paid    = sudah dibayar
            | late    = terlambat
            |--------------------------------------------------------------------------
            */
            $table->enum('status', [
                'pending',
                'paid',
                'late'
            ])->default('pending');

            /*
            |--------------------------------------------------------------------------
            | Waktu Pembayaran
            |--------------------------------------------------------------------------
            */
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_installments');
    }
};