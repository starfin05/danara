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

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Relasi User
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | DATA NASABAH
            |--------------------------------------------------------------------------
            */

            $table->string('full_name');

            $table->string('phone');

            $table->text('address');

            $table->string('job');

            $table->string('ktp_photo')->nullable();

            /*
            |--------------------------------------------------------------------------
            | KONTAK DARURAT
            |--------------------------------------------------------------------------
            */

            $table->string('emergency_name');

            $table->string('emergency_phone');

            $table->string('emergency_relation');

            /*
            |--------------------------------------------------------------------------
            | DATA PINJAMAN
            |--------------------------------------------------------------------------
            */

            $table->decimal('amount',15,2);

            $table->decimal('interest_rate',5,2)->default(25);

            $table->decimal('interest_amount',15,2)->default(0);

            $table->decimal('admin_fee',15,2)->default(0);

            $table->decimal('saving_amount',15,2)->default(0);

            $table->decimal('disbursed_amount',15,2)->default(0);

            $table->decimal('total_bill',15,2)->default(0);

            $table->enum('tenor',[

                'harian',

                'mingguan',

            ]);

            /*
            |--------------------------------------------------------------------------
            | JUMLAH CICILAN
            |--------------------------------------------------------------------------
            */

            $table->integer('installment')->default(0);

            /*
            |--------------------------------------------------------------------------
            | TUJUAN
            |--------------------------------------------------------------------------
            */

            $table->string('purpose');

            $table->text('note')->nullable();

            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            $table->enum('status',[

                'pending',

                'approved',

                'rejected',

                'paid'

            ])->default('pending');

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN
            |--------------------------------------------------------------------------
            */

            $table->decimal('paid_amount',15,2)->default(0);

            $table->decimal('remaining_amount',15,2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | APPROVAL ADMIN
            |--------------------------------------------------------------------------
            */

            $table->timestamp('approved_at')->nullable();

            $table->unsignedBigInteger('approved_by')->nullable();

            $table->timestamps();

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