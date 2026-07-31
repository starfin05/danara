<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use App\Models\Loan;
use App\Models\LoanInstallment;
use App\Models\PaymentSubmission;

class CollectorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard Collector
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $collector = Auth::user()->collector;

     $loans = Loan::with([
    'user',
    'installments'
])
->where('collector_id', $collector->id)
->where('status', 'approved')
->whereHas('installments', function ($q) {

    $q->where('status', 'pending')
      ->whereDate('due_date', '<', now()->toDateString());

})
->latest()
->get();

        /*
        |--------------------------------------------------------------------------
        | Statistik Dashboard
        |--------------------------------------------------------------------------
        */

        $totalCustomers = $loans->count();

        $today = now()->toDateString();

        $todayBills = LoanInstallment::whereHas('loan', function ($q) use ($collector) {
                $q->where('collector_id', $collector->id);
            })
            ->whereDate('due_date', $today)
            ->where('status', 'pending')
            ->count();

        $lateBills = LoanInstallment::whereHas('loan', function ($q) use ($collector) {
                $q->where('collector_id', $collector->id);
            })
            ->whereDate('due_date', '<', $today)
            ->where('status', 'pending')
            ->count();

        $paidToday = LoanInstallment::whereHas('loan', function ($q) use ($collector) {
                $q->where('collector_id', $collector->id);
            })
            ->whereDate('paid_at', $today)
            ->where('status', 'paid')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Tagihan Hari Ini
        |--------------------------------------------------------------------------
        */

        $todayInstallments = LoanInstallment::with('loan')
            ->whereHas('loan', function ($q) use ($collector) {
                $q->where('collector_id', $collector->id);
            })
            ->whereDate('due_date', $today)
            ->where('status', 'pending')
            ->orderBy('due_date')
            ->get();

        return view(
            'collector.index',
            compact(
                'collector',
                'loans',
                'totalCustomers',
                'todayBills',
                'lateBills',
                'paidToday',
                'todayInstallments'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Daftar Nasabah Saya
    |--------------------------------------------------------------------------
    */

    public function customers()
    {
        $collector = Auth::user()->collector;
$loans = Loan::with([
    'user',
    'installments'
])
->where('collector_id', $collector->id)
->where('status', 'approved')

->whereHas('installments', function ($q) {

    $q->where('status', 'pending')
      ->whereDate('due_date', '<', now()->toDateString());

})

->latest()
->get();

        return view(
            'collector.customers',
            compact(
                'collector',
                'loans'
            )
            
        );

    }

    /*
|--------------------------------------------------------------------------
| Penagihan Hari Ini
|--------------------------------------------------------------------------
*/

public function collectionToday()
{
    $collector = Auth::user()->collector;

    $installments = LoanInstallment::with([
        'loan.user'
    ])
    ->whereHas('loan', function ($q) use ($collector) {
        $q->where('collector_id', $collector->id);
    })
    ->where('status', 'pending')
    ->whereDate('due_date', '<=', now())
    ->orderBy('due_date')
    ->get();

    return view(
        'collector.collection-today',
        compact(
            'collector',
            'installments'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | Detail Pinjaman Nasabah
    |--------------------------------------------------------------------------
    */

    public function showLoan(Loan $loan)
    {
        $collector = Auth::user()->collector;

        /*
        |--------------------------------------------------------------------------
        | Pastikan hanya collector yang ditugaskan
        |--------------------------------------------------------------------------
        */

        if ($loan->collector_id != $collector->id) {
            abort(403);
        }

        $loan->load([
            'user',
            'installments'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Statistik Cicilan
        |--------------------------------------------------------------------------
        */

        $paid = $loan->installments
            ->where('status', 'paid')
            ->count();

        $pending = $loan->installments
            ->where('status', 'pending')
            ->count();

        $late = $loan->installments
            ->filter(function ($item) {
                return $item->status == 'pending'
                    && $item->due_date < now()->toDateString();
            })
            ->count();

        $total = $loan->installments->count();

        $progress = $total > 0
            ? round(($paid / $total) * 100)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Cicilan Berikutnya
        |--------------------------------------------------------------------------
        */

        $nextInstallment = $loan->installments
            ->where('status', 'pending')
            ->sortBy('due_date')
            ->first();

        return view(
            'collector.show-loan',
            compact(
                'collector',
                'loan',
                'paid',
                'pending',
                'late',
                'total',
                'progress',
                'nextInstallment'
            )
        );
    }

    /*
|--------------------------------------------------------------------------
| Tandai Sudah Ditagih
|--------------------------------------------------------------------------
*/
public function markVisited(LoanInstallment $installment)
{
    $collector = Auth::user()->collector;

    if ($installment->loan->collector_id != $collector->id) {
        abort(403);
    }

    if ($installment->collection_status == 'visited') {
        return back()->with(
            'error',
            'Cicilan ini sudah ditandai.'
        );
    }

    $installment->update([
        'collection_status' => 'visited',
        'visited_at' => now(),
    ]);

    return back()->with(
        'success',
        'Status penagihan berhasil diperbarui.'
    );
}

/*
|--------------------------------------------------------------------------
| Daftar Pembayaran Masuk
|--------------------------------------------------------------------------
*/

public function payments()
{
    $collector = Auth::user()->collector;
$payments = PaymentSubmission::with([
        'loan',
        'installment',
        'user'
    ])
    ->whereHas('loan', function ($q) use ($collector) {
        $q->where('collector_id', $collector->id);
    })

    // HANYA CICILAN MENUNGGAK
    ->whereHas('installment', function ($q) {

        $q->where('status', 'pending')
          ->whereDate('due_date', '<', now()->toDateString());

    })

    ->latest()
    ->get();

    return view(
        'collector.payments.index',
        compact(
            'collector',
            'payments'
        )
    );
}

/*
|--------------------------------------------------------------------------
| Detail Bukti Pembayaran
|--------------------------------------------------------------------------
*/

public function paymentDetail(
    PaymentSubmission $payment
)

{
    $collector = Auth::user()->collector;

    if ($payment->loan->collector_id != $collector->id) {
        abort(403);
    }

    $payment->load([
        'loan',
        'installment',
        'user'
    ]);

    return view(
        'collector.payments.detail',
        compact('payment')
    );
}

/*
|--------------------------------------------------------------------------
| Verifikasi Pembayaran
|--------------------------------------------------------------------------
*/

public function verifyPayment(
    PaymentSubmission $payment
)

{
    $collector = Auth::user()->collector;

    /*
    |--------------------------------------------------------------------------
    | Pastikan pembayaran milik collector
    |--------------------------------------------------------------------------
    */

    if ($payment->loan->collector_id != $collector->id) {
        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Jika sudah diverifikasi sebelumnya
    |--------------------------------------------------------------------------
    */

    if ($payment->status == 'verified') {

        return back()->with(
            'error',
            'Pembayaran sudah diverifikasi.'
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Collector hanya memverifikasi
    |--------------------------------------------------------------------------
    */

   $payment->update([

    'status' => 'rejected',

    'verified_by' => Auth::id(),

    'verified_at' => now(),

]);

return back()->with(
    'success',
    'Pembayaran ditolak.'
  );
}

/*
|--------------------------------------------------------------------------
| Tolak Pembayaran
|--------------------------------------------------------------------------
*/

public function rejectPayment(
    PaymentSubmission $payment
)

{
    $collector = Auth::user()->collector;

   if ($payment->loan->collector_id != $collector->id) {
    abort(403);
}

if ($payment->status != 'pending') {

    return back()->with(
        'error',
        'Pembayaran sudah diproses.'
    );

}

$payment->update([

    'status' => 'verified',

    'verified_by' => Auth::id(),

    'verified_at' => now(),

]);

return back()->with(
    'success',
    'Pembayaran berhasil diverifikasi dan dikirim ke Admin.'
  );
 }

 /*
|--------------------------------------------------------------------------
| Penagihan Hari Ini
|--------------------------------------------------------------------------
*/

public function todayCollections()
{
    $collector = Auth::user()->collector;

    $installments = LoanInstallment::with([
        'loan.user'
    ])
    ->whereHas('loan', function ($q) use ($collector) {
        $q->where('collector_id', $collector->id);
    })
    ->where('status', 'pending')
    ->whereDate('due_date', '<=', now()->toDateString())
    ->orderBy('due_date')
    ->get();

    return view(
        'collector.collection-today',
        compact('installments')
    );
}

/*
|--------------------------------------------------------------------------
| Riwayat Penagihan
|--------------------------------------------------------------------------
*/

public function collectionHistory()
{
    $collector = Auth::user()->collector;

    $installments = LoanInstallment::with([
        'loan.user'
    ])
    ->whereHas('loan', function ($q) use ($collector) {
        $q->where('collector_id', $collector->id);
    })
    ->where('collection_status', 'visited')
    ->latest('visited_at')
    ->get();

    return view(
        'collector.collection-history',
        compact('installments')
    );
}

}