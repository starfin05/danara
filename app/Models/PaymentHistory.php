<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentHistory extends Model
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

        'received_by',

        'amount',

        'payment_method',

        'payment_proof',

        'note',

        'paid_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'paid_at' => 'datetime',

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
    | Relasi Nasabah
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Petugas yang menerima pembayaran
    |--------------------------------------------------------------------------
    */

    public function receiver()
    {
        return $this->belongsTo(
            User::class,
            'received_by'
        );
    }
}