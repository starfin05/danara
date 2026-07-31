<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Loan;
use App\Models\LoanInstallment;

class InstallmentController extends Controller
{
    /**
     * ===============================================================
     * Menampilkan daftar cicilan milik nasabah
     * ===============================================================
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Ambil pinjaman terakhir beserta collector
        |--------------------------------------------------------------------------
        */

        $loan = Loan::with('collector')
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Jika belum memiliki pinjaman
        |--------------------------------------------------------------------------
        */

        if (!$loan) {

            return view('installments.index', [
                'loan' => null,
                'installments' => collect(),
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Ambil seluruh cicilan beserta status upload pembayaran
        |--------------------------------------------------------------------------
        */

        $installments = LoanInstallment::with([
                'loan',
                'paymentSubmission',
            ])
            ->where('loan_id', $loan->id)
            ->orderBy('installment_number')
            ->get();

        return view(
            'installments.index',
            compact(
                'loan',
                'installments'
            )
        );
    }
}