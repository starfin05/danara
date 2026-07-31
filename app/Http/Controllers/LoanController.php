<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        return view('loan.index');
    }

   public function store(Request $request)
{
  
    $request->validate([

    'full_name' => 'required|string|max:255',
    'phone' => 'required|string|max:20',
    'address' => 'required|string',
    'job' => 'required|string|max:100',

    // Upload Foto KTP
    'ktp_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',

    'emergency_name' => 'required|string|max:255',
    'emergency_phone' => 'required|string|max:20',
    'emergency_relation' => 'required|string|max:100',

    'amount' => 'required|numeric|min:100000',

    'tenor' => 'required|in:harian,mingguan',

    'purpose' => 'required|string|max:255',

    'note' => 'nullable|string|max:1000',

]);

        /*
        |--------------------------------------------------------------------------
        | Perhitungan Pinjaman
        |--------------------------------------------------------------------------
        */

        $amount = $request->amount;

        // bunga 25%
        $interestRate = 25;
        $interestAmount = $amount * ($interestRate / 100);

        // admin 5%
        $adminFee = $amount * 0.05;

        // tabungan 5%
        $savingAmount = $amount * 0.05;

        // uang diterima nasabah
        $disbursedAmount = $amount - $adminFee - $savingAmount;

        // total tagihan
        $totalBill = $amount + $interestAmount;

        // jumlah cicilan
        $installment = $request->tenor == 'harian'
            ? 25
            : 5;

            /*
|--------------------------------------------------------------------------
| Upload Foto KTP
|--------------------------------------------------------------------------
*/

$ktpPhoto = null;

if ($request->hasFile('ktp_photo')) {

    $ktpPhoto = $request
        ->file('ktp_photo')
        ->store('ktp', 'public');

}

        Loan::create([

            'user_id' => Auth::id(),

            // DATA NASABAH
            'full_name' => $request->full_name,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'job'       => $request->job,

            'ktp_photo' => $ktpPhoto,
            'emergency_name' => $request->emergency_name,
            'emergency_phone' => $request->emergency_phone,
            'emergency_relation' => $request->emergency_relation,

            // DATA PINJAMAN
            'amount' => $amount,

            'interest_rate' => $interestRate,
            'interest_amount' => $interestAmount,

            'admin_fee' => $adminFee,
            'saving_amount' => $savingAmount,

            'disbursed_amount' => $disbursedAmount,

            'total_bill' => $totalBill,

            'tenor' => $request->tenor,

            'installment' => $installment,

            'purpose' => $request->purpose,

            'note' => $request->note,

            'status' => 'pending',

            'paid_amount' => 0,

            'remaining_amount' => $totalBill,

        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Pengajuan pinjaman berhasil dikirim.');
    }

    public function show(Loan $loan)
    {
        $loan->load('installments');

        $totalInstallment = $loan->installments->count();

        $paidInstallment = $loan->installments
            ->where('status', 'paid')
            ->count();

        $progress = $totalInstallment > 0
            ? round(($paidInstallment / $totalInstallment) * 100)
            : 0;

        return view('loan.show', compact(
            'loan',
            'totalInstallment',
            'paidInstallment',
            'progress'
        ));
    }
}