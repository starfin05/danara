<?php

namespace App\Http\Controllers;

use App\Models\LoanInstallment;
use App\Models\PaymentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentSubmissionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Form Upload Bukti Pembayaran
    |--------------------------------------------------------------------------
    */

    public function create(LoanInstallment $installment)
    {
     
        /*
        |--------------------------------------------------------------------------
        | Pastikan cicilan milik user
        |--------------------------------------------------------------------------
        */

        if ($installment->loan->user_id != Auth::id()) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Jika cicilan sudah lunas
        |--------------------------------------------------------------------------
        */

        if ($installment->status === 'paid') {
            return back()->with(
                'error',
                'Cicilan ini sudah lunas.'
            );
        }
        
        /*
        |--------------------------------------------------------------------------
        | Cek upload pembayaran terakhir
        |--------------------------------------------------------------------------
        */

        $lastSubmission = PaymentSubmission::where(
                'installment_id',
                $installment->id
            )
            ->latest()
            ->first();

        if ($lastSubmission) {

            if ($lastSubmission->status === 'pending') {

                return back()->with(
                    'error',
                   'Bukti pembayaran masih menunggu verifikasi Admin.'
                );

            }

            if ($lastSubmission->status === 'verified') {

                return back()->with(
                    'error',
                    'Pembayaran sedang menunggu finalisasi Admin.'
                );

            }

            if ($lastSubmission->status === 'paid') {

                return back()->with(
                    'error',
                    'Cicilan ini sudah lunas.'
                );

            }

            // status rejected -> boleh upload ulang

        }

        $paymentInfo = config('payment');

                     return view(
                            'installments.payment',
                      compact(
                             'installment',
                               'paymentInfo'
    ) 
);
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Bukti Pembayaran
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, LoanInstallment $installment)
    {
        /*
        |--------------------------------------------------------------------------
        | Pastikan cicilan milik user
        |--------------------------------------------------------------------------
        */

        if ($installment->loan->user_id != Auth::id()) {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Jika cicilan sudah lunas
        |--------------------------------------------------------------------------
        */

        if ($installment->status === 'paid') {

            return back()->with(
                'error',
                'Cicilan sudah lunas.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Cek upload pembayaran terakhir
        |--------------------------------------------------------------------------
        */

        $lastSubmission = PaymentSubmission::where(
                'installment_id',
                $installment->id
            )
            ->latest()
            ->first();

        if ($lastSubmission) {

            if ($lastSubmission->status === 'pending') {

                return back()->with(
                    'error',
                    'Masih menunggu verifikasi Admin.'
                );

            }

            if ($lastSubmission->status === 'verified') {

                return back()->with(
                    'error',
                    'Pembayaran sedang diproses Admin.'
                );

            }

            if ($lastSubmission->status === 'paid') {

                return back()->with(
                    'error',
                    'Cicilan ini sudah lunas.'
                );

            }

            // status rejected -> boleh upload ulang

        }

        /*
        |--------------------------------------------------------------------------
        | Validasi Form
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'sender_name'   => 'required|string|max:100',
            'sender_bank'   => 'required|string|max:100',
            'transfer_date' => 'required|date',
            'proof_photo'   => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'note'          => 'nullable|string|max:500',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Bukti Pembayaran
        |--------------------------------------------------------------------------
        */

        $photo = $request->file('proof_photo')
            ->store('payment_proofs', 'public');

        /*
        |--------------------------------------------------------------------------
        | Simpan Pengajuan Pembayaran
        |--------------------------------------------------------------------------
        */

        PaymentSubmission::create([

            'loan_id'        => $installment->loan_id,
            'installment_id' => $installment->id,
            'user_id'        => Auth::id(),
            'sender_name'    => $request->sender_name,
            'sender_bank'    => $request->sender_bank,
            'transfer_date'  => $request->transfer_date,
            'proof_photo'    => $photo,
            'note'           => $request->note,
            'status'         => 'pending',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('installments.index')
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim dan menunggu verifikasi Admin.'
            );
    }
}