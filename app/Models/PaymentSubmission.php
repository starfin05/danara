<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentSubmission extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

   protected $fillable = [
    'loan_id',
    'installment_id',
    'user_id',
    'sender_name',
    'sender_bank',
    'transfer_date',
    'proof_photo',
    'note',
    'status',
    'verified_by',
    'verified_at',
];
    /*
    |--------------------------------------------------------------------------
    | Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'transfer_date' => 'date',

        'verified_at'   => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi Loan
    |--------------------------------------------------------------------------
    */

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Installment
    |--------------------------------------------------------------------------
    */

    public function installment()
    {
        return $this->belongsTo(
            LoanInstallment::class,
            'installment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi User (Nasabah)
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Admin Verifikator
    |--------------------------------------------------------------------------
    */

    public function verifier()
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Collector
    |--------------------------------------------------------------------------
    */

    public function collector()
    {
        return $this->hasOneThrough(
            Collector::class,
            Loan::class,
            'id',
            'id',
            'loan_id',
            'collector_id'
        );
    }
}