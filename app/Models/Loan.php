<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Collector;
use App\Models\LoanInstallment;
use App\Models\PaymentHistory;
use App\Models\PaymentSubmission;

class Loan extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | Relasi
        |--------------------------------------------------------------------------
        */

        'user_id',
        'collector_id', // ← INI YANG TADI HILANG

        /*
        |--------------------------------------------------------------------------
        | Data Nasabah
        |--------------------------------------------------------------------------
        */

        'full_name',
        'phone',
        'address',
        'job',
        'ktp_photo',

        /*
        |--------------------------------------------------------------------------
        | Kontak Darurat
        |--------------------------------------------------------------------------
        */

        'emergency_name',
        'emergency_phone',
        'emergency_relation',

        /*
        |--------------------------------------------------------------------------
        | Data Pinjaman
        |--------------------------------------------------------------------------
        */

        'amount',
        'interest_rate',
        'interest_amount',
        'admin_fee',
        'saving_amount',
        'disbursed_amount',
        'total_bill',
        'tenor',
        'installment',
        'purpose',
        'note',

        /*
        |--------------------------------------------------------------------------
        | Status Pinjaman
        |--------------------------------------------------------------------------
        */

        'status',
        'paid_amount',
        'remaining_amount',

        /*
        |--------------------------------------------------------------------------
        | Approval
        |--------------------------------------------------------------------------
        */

        'approved_at',
        'approved_by',
    ];

    /*
    |--------------------------------------------------------------------------
    | Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'approved_at'      => 'datetime',

        'interest_rate'    => 'decimal:2',
        'interest_amount'  => 'decimal:2',
        'admin_fee'        => 'decimal:2',
        'saving_amount'    => 'decimal:2',
        'disbursed_amount' => 'decimal:2',
        'total_bill'       => 'decimal:2',

        'paid_amount'      => 'decimal:2',
        'remaining_amount' => 'decimal:2',
    ];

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
    | Relasi Admin Approval
    |--------------------------------------------------------------------------
    */

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Collector
    |--------------------------------------------------------------------------
    */

    public function collector()
    {
        return $this->belongsTo(Collector::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Angsuran
    |--------------------------------------------------------------------------
    */

    public function installments()
    {
        return $this->hasMany(LoanInstallment::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Riwayat Pembayaran
    |--------------------------------------------------------------------------
    */

    public function paymentHistories()
    {
        return $this->hasMany(PaymentHistory::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Upload Bukti Pembayaran
    |--------------------------------------------------------------------------
    */

    public function paymentSubmissions()
    {
        return $this->hasMany(PaymentSubmission::class);
    }
}