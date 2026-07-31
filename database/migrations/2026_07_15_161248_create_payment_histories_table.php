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
        Schema::create('payment_histories', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relasi
            |--------------------------------------------------------------------------
            */

            $table->foreignId('loan_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('installment_id')
                ->constrained('loan_installments')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Nasabah
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Collector / Admin yang menerima pembayaran
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('received_by')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Nominal Pembayaran
            |--------------------------------------------------------------------------
            */

            $table->decimal('amount', 15, 2);

            /*
            |--------------------------------------------------------------------------
            | Metode Pembayaran
            |--------------------------------------------------------------------------
            */

            $table->enum('payment_method', [

                'cash',

                'transfer',

                'qris',

            ])->default('cash');

            /*
            |--------------------------------------------------------------------------
            | Bukti Pembayaran
            |--------------------------------------------------------------------------
            */

            $table->string('payment_proof')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Catatan
            |--------------------------------------------------------------------------
            */

            $table->text('note')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Waktu Pembayaran
            |--------------------------------------------------------------------------
            */

            $table->timestamp('paid_at');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_histories');
    }
};