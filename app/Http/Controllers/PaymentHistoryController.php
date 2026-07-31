<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\PaymentSubmission;

class PaymentHistoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Riwayat Pembayaran Nasabah
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $payments = PaymentSubmission::with([
                'loan',
                'installment',
            ])
            ->where('user_id', Auth::id())
            ->orderByDesc('transfer_date')
            ->orderByDesc('created_at')
            ->get();

        return view(
            'payments.index',
            compact('payments')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Riwayat Pembayaran
    |--------------------------------------------------------------------------
    */

    public function show(PaymentSubmission $payment)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan hanya pemilik pembayaran yang dapat melihat
        |--------------------------------------------------------------------------
        */

        if ($payment->user_id != Auth::id()) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Load Relasi
        |--------------------------------------------------------------------------
        */
$payment->load([
    'loan',
    'installment',
    'user',
]);

        return view(
            'payments.show',
            compact('payment')
        );
    }
}