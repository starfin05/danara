<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Loan;
use App\Models\User;
use App\Models\PaymentSubmission;
use App\Models\PaymentHistory;

class LoanInstallment extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'loan_id',

        'installment_number',

        'amount',

        'due_date',

        'status',

        'paid_at',

        // Status Penagihan Collector
        'collection_status',

        'visited_at',

    ];

    /*
    |--------------------------------------------------------------------------
    | Casting
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'due_date'   => 'date',

        'paid_at'    => 'datetime',

        'visited_at' => 'datetime',

        'amount'     => 'decimal:2',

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
    | Shortcut ke User (Nasabah)
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            Loan::class,
            'id',
            'id',
            'loan_id',
            'user_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Upload Bukti Pembayaran
    |--------------------------------------------------------------------------
    */

    public function paymentSubmission()
    {
        return $this->hasOne(
            PaymentSubmission::class,
            'installment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Riwayat Pembayaran
    |--------------------------------------------------------------------------
    */

    public function paymentHistory()
    {
        return $this->hasOne(
            PaymentHistory::class,
            'installment_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Pending
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Overdue
    |--------------------------------------------------------------------------
    */

    public function scopeOverdue($query)
    {
        return $query
            ->where('status', 'pending')
            ->whereDate('due_date', '<', now());
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Sudah Ditagih
    |--------------------------------------------------------------------------
    */

    public function scopeVisited($query)
    {
        return $query->where('collection_status', 'visited');
    }

    /*
    |--------------------------------------------------------------------------
    | Scope Belum Ditagih
    |--------------------------------------------------------------------------
    */

    public function scopeNotVisited($query)
    {
        return $query->where('collection_status', 'pending');
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah cicilan sudah lunas.
     */
    public function isPaid()
    {
        return $this->status === 'paid';
    }

    /**
     * Cek apakah cicilan sudah memiliki bukti pembayaran.
     */
    public function hasPaymentSubmission()
    {
        return $this->paymentSubmission !== null;
    }
}