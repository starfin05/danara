<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\User;
use App\Models\LoanInstallment;
use Carbon\Carbon;
use App\Models\Collector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\PaymentSubmission;
use App\Models\PaymentHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
   /*
|--------------------------------------------------------------------------
| Dashboard Admin
|--------------------------------------------------------------------------
*/

public function index()
{
    $pendingLoans = Loan::where('status', 'pending')
        ->latest()
        ->get();

    $approvedLoans = Loan::where('status', 'approved')->count();

    $rejectedLoans = Loan::where('status', 'rejected')->count();

    $totalUsers = User::where('role', 'nasabah')->count();

    $totalLoanAmount = Loan::where('status', 'approved')
        ->sum('amount');

    /*
    |--------------------------------------------------------------------------
    | Pembayaran yang Sudah Diverifikasi Collector
    |--------------------------------------------------------------------------
    */

    $verifiedPayments = PaymentSubmission::with([
        'loan',
        'installment',
        'user'
    ])
    ->where('status', 'verified')
    ->latest()
    ->take(10)
    ->get();

    return view(
        'admin.index',
        compact(
            'pendingLoans',
            'approvedLoans',
            'rejectedLoans',
            'totalUsers',
            'totalLoanAmount',
            'verifiedPayments'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | Detail Pengajuan Pinjaman
    |--------------------------------------------------------------------------
    */

    public function show(Loan $loan)
{
    $collectors = Collector::with('user')
        ->where('status', 'aktif')
        ->get();

    return view('admin.show', compact(
        'loan',
        'collectors'
    ));
}
  /*
|--------------------------------------------------------------------------
| Approve Pinjaman
|--------------------------------------------------------------------------
*/
public function approve(Request $request, Loan $loan)
{
    /*
    |--------------------------------------------------------------------------
    | Cek Status Pinjaman
    |--------------------------------------------------------------------------
    */
    if ($loan->status !== 'pending') {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Pinjaman sudah diproses.',
            ], 422);
        }
        return back()->with(
            'error',
            'Pinjaman sudah diproses.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi Collector
    |--------------------------------------------------------------------------
    */

    $request->validate([
        'collector_id' => 'required|exists:collectors,id',
    ]);

    /*
    |--------------------------------------------------------------------------
    | Update Data Pinjaman
    |--------------------------------------------------------------------------
    */

    $loan->update([

        'status'           => 'approved',

        'collector_id'     => $request->collector_id,

        'remaining_amount' => $loan->total_bill,

        'approved_at'      => now(),

        'approved_by'      => auth()->id(),

    ]);

    /*
    |--------------------------------------------------------------------------
    | Generate Jadwal Angsuran
    |--------------------------------------------------------------------------
    */

    $jumlahCicilan = $loan->installment;

    $nominalPerCicilan = round(
        $loan->total_bill / $jumlahCicilan,
        2
    );

    for ($i = 1; $i <= $jumlahCicilan; $i++) {

        LoanInstallment::create([

            'loan_id'            => $loan->id,

            'installment_number' => $i,

            'amount'             => $nominalPerCicilan,

            'due_date' => $loan->tenor === 'harian'
                ? Carbon::today()->addDays($i)
                : Carbon::today()->addWeeks($i),

            'status'  => 'pending',

            'paid_at' => null,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Redirect
    |--------------------------------------------------------------------------
    */
if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Pinjaman berhasil disetujui dan collector berhasil ditugaskan.',
            'status'  => $loan->status,
        ]);
    }

    return redirect()
        ->route('admin.dashboard')
        ->with(
            'success',
            'Pinjaman berhasil disetujui dan collector berhasil ditugaskan.'
        );
}

    /*
    |--------------------------------------------------------------------------
    | Reject Pinjaman
    |--------------------------------------------------------------------------
    */
public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pinjaman sudah diproses.',
                ], 422);
            }

            return back()->with(
                'error',
                'Pinjaman sudah diproses.'
            );
        }

        $loan->update([

            'status' => 'rejected',

        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pinjaman berhasil ditolak.',
                'status'  => $loan->status,
            ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Pinjaman berhasil ditolak.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola Nasabah
    |--------------------------------------------------------------------------
    */

    public function users()
    {
        $users = User::where('role', 'nasabah')
            ->latest()
            ->paginate(10);

        return view('admin.users', compact('users'));
    }

    /*
    |--------------------------------------------------------------------------
    | Detail Nasabah
    |--------------------------------------------------------------------------
    */

    public function userDetail(User $user)
    {
        $loans = Loan::where('user_id', $user->id)
            ->latest()
            ->get();

        $activeLoan = Loan::where('user_id', $user->id)
            ->where('status', 'approved')
            ->latest()
            ->first();

        return view('admin.user-detail', compact(
            'user',
            'loans',
            'activeLoan'
        ));
    }

    public function collectors()

    {
    $collectors = Collector::latest()->paginate(10);

    return view('admin.collectors', compact('collectors'));
    }

    public function createCollector()

    {
    return view('admin.collector-create');
    }

    public function storeCollector(Request $request)
{
    $request->validate([

    'name' => 'required|string|max:100',

    'email' => 'required|email|unique:users,email',

    'phone' => 'required|string|max:20',

    'address' => 'nullable|string',

    'area' => 'required|string|max:100',

    'password' => 'required|string|min:8|confirmed',

]);

    
    /*
    |--------------------------------------------------------------------------
    | Buat Akun User
    |--------------------------------------------------------------------------
    */

   $user = User::create([

    'name' => $request->name,

    'email' => $request->email,

    'password' => Hash::make($request->password),

    'role' => 'collector',

]);

    /*
    |--------------------------------------------------------------------------
    | Buat Profil Collector
    |--------------------------------------------------------------------------
    */

    Collector::create([

        'user_id' => $user->id,

        'name'    => $request->name,

        'email'   => $request->email,

        'phone'   => $request->phone,

        'address' => $request->address,

        'area'    => $request->area,

        'status'  => 'aktif',

    ]);

   return redirect()
    ->route('admin.collectors')
    ->with(
        'success',
        'Collector berhasil ditambahkan.'
    );
}

/*
|--------------------------------------------------------------------------
| EDIT COLLECTOR
|--------------------------------------------------------------------------
*/

public function editCollector(Collector $collector)
{
    return view('admin.collector-edit', compact('collector'));
}

/*
|--------------------------------------------------------------------------
| UPDATE COLLECTOR
|--------------------------------------------------------------------------
*/

public function updateCollector(Request $request, Collector $collector)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'phone'   => 'required|max:20',
        'area'    => 'required|max:255',
        'address' => 'required',
    ]);

    $collector->update([
        'name'    => $request->name,
        'email'   => $request->email,
        'phone'   => $request->phone,
        'area'    => $request->area,
        'address' => $request->address,
    ]);

    return redirect()
        ->route('admin.collectors')
        ->with('success', 'Data collector berhasil diperbarui.');
}

public function payments()
{
  $payments = PaymentSubmission::with([
    'user',
    'loan',
    'installment'
])
->where(function ($q) {
    $q->where('status', 'verified')
      ->orWhere(function ($q2) {
          $q2->where('status', 'pending')
             ->whereHas('installment', function ($q3) {
                 $q3->whereDate('due_date', '>=', now()->toDateString());
             });
      });
})
->latest()
->paginate(10);

    return view(
        'admin.payments.index',
        compact('payments')
    );
}

/*
|--------------------------------------------------------------------------
| Detail Bukti Pembayaran
|--------------------------------------------------------------------------
*/

public function paymentDetail(PaymentSubmission $payment)
{
    $payment->load([
        'user',
        'loan',
        'installment',
    ]);

    return view(
        'admin.payments.detail',
        compact('payment')
    );
}

public function verifyPayment(PaymentSubmission $payment)
{
    /*
    |--------------------------------------------------------------------------
    | Cek apakah cicilan ini menunggak (sudah lewat jatuh tempo)
    |--------------------------------------------------------------------------
    */
    $isOverdue = $payment->installment
        && $payment->installment->due_date < now();

    /*
    |--------------------------------------------------------------------------
    | Kalau menunggak, wajib sudah diverifikasi Collector dulu.
    | Kalau tepat waktu, Admin boleh finalisasi langsung dari status pending.
    |--------------------------------------------------------------------------
    */
    if ($isOverdue && $payment->status != 'verified') {
        return back()->with(
            'error',
            'Pembayaran cicilan yang menunggak harus diverifikasi Collector terlebih dahulu.'
        );
    }

    if (!$isOverdue && !in_array($payment->status, ['pending', 'verified'])) {
        return back()->with(
            'error',
            'Pembayaran ini sudah diproses.'
        );
    }

    DB::transaction(function () use ($payment) {

        /*
        |--------------------------------------------------------------------------
        | 1. Finalisasi pembayaran
        |--------------------------------------------------------------------------
        */
$payment->update([

    'status' => 'paid',

]);
        /*
        |--------------------------------------------------------------------------
        | 2. Ambil cicilan
        |--------------------------------------------------------------------------
        */

        $installment = $payment->installment;

        $installment->update([

            'status'  => 'paid',

            'paid_at' => now(),

        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Update data pinjaman
        |--------------------------------------------------------------------------
        */

        $loan = $payment->loan;

        $loan->paid_amount += $installment->amount;

        $loan->remaining_amount -= $installment->amount;

        if ($loan->remaining_amount < 0) {

            $loan->remaining_amount = 0;

        }

        /*
        |--------------------------------------------------------------------------
        | 4. Cek apakah semua cicilan sudah lunas
        |--------------------------------------------------------------------------
        */

        $remainingInstallment = LoanInstallment::where(
                'loan_id',
                $loan->id
            )
            ->where('status', 'pending')
            ->count();

        if ($remainingInstallment == 0) {

            $loan->status = 'paid';

            $loan->remaining_amount = 0;

        }

        $loan->save();

        /*
        |--------------------------------------------------------------------------
        | 5. Simpan ke riwayat pembayaran
        |--------------------------------------------------------------------------
        */

       PaymentHistory::create([

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    'loan_id'        => $loan->id,

    'installment_id' => $installment->id,

    'user_id'        => $payment->user_id,

    /*
    |--------------------------------------------------------------------------
    | Petugas yang menerima (Admin Finalisasi)
    |--------------------------------------------------------------------------
    */

    'received_by'    => Auth::id(),

    /*
    |--------------------------------------------------------------------------
    | Nominal
    |--------------------------------------------------------------------------
    */

    'amount'         => $installment->amount,

    /*
    |--------------------------------------------------------------------------
    | Data Transfer dari PaymentSubmission
    |--------------------------------------------------------------------------
    */

    'payment_method' => 'transfer',

    'payment_proof'  => $payment->proof_photo,

    'note'           => $payment->note,

    /*
    |--------------------------------------------------------------------------
    | Waktu pembayaran
    |--------------------------------------------------------------------------
    */

    'paid_at'        => now(),

]);

    });

    return redirect()
        ->route('admin.payments')
        ->with(
            'success',
            'Pembayaran berhasil difinalisasi.'
        );
}

public function rejectPayment(PaymentSubmission $payment)
{
   if ($payment->status != 'pending') {

    return back()->with(
        'error',
        'Pembayaran sudah diproses.'
    );

}

$payment->update([

    'status' => 'rejected',

    'verified_by' => Auth::id(),

    'verified_at' => now(),

]);

    return redirect()
        ->route('admin.payments')
        ->with(
            'success',
            'Pembayaran berhasil ditolak.'
        );
}

/*
|--------------------------------------------------------------------------
| Jadwal Penagihan
|--------------------------------------------------------------------------
*/
public function collectionSchedule()
{
    $installments = LoanInstallment::with([
        'loan.collector',
        'loan.user',
    ])
    ->where('status', 'pending')
    ->whereDate('due_date', '<=', now())
    ->orderBy('due_date')
    ->get();

    return view(
        'admin.collection-schedule',
        compact('installments')
    );
}

/*
|--------------------------------------------------------------------------
| Laporan
|--------------------------------------------------------------------------
*/
public function reports()
{
    $totalUsers = User::where('role', 'user')->count();

    $totalCollectors = Collector::count();

    $totalLoans = Loan::count();

    $activeLoans = Loan::where('status', 'approved')->count();

    $paidLoans = Loan::where('status', 'paid')->count();

    $totalPaid = PaymentHistory::sum('amount');

    $histories = PaymentHistory::with([
        'user',
        'loan',
        'installment'
    ])
    ->latest()
    ->take(10)
    ->get();

    return view(
        'admin.reports',
        compact(
            'totalUsers',
            'totalCollectors',
            'totalLoans',
            'activeLoans',
            'paidLoans',
            'totalPaid',
            'histories'
        )
    );
}   

}