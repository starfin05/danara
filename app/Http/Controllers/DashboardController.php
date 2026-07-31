<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Loan;
use App\Models\LoanInstallment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | COLLECTOR
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'collector') {
            return redirect()->route('collector.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | NASABAH
        |--------------------------------------------------------------------------
        */

        $loan = Loan::where('user_id', $user->id)
            ->latest()
            ->first();

        $hasLoan = !is_null($loan);

        $progress = 0;

        $totalInstallment = 0;

        $paidInstallment = 0;

        $remainingInstallment = 0;

        $nextInstallment = null;

        /*
        |--------------------------------------------------------------------------
        | Status Dashboard
        |--------------------------------------------------------------------------
        */

        $dashboardStatus = 'no-loan';

        if ($hasLoan) {

            $totalInstallment = LoanInstallment::where(
                'loan_id',
                $loan->id
            )->count();

            $paidInstallment = LoanInstallment::where(
                'loan_id',
                $loan->id
            )
            ->where('status', 'paid')
            ->count();

            $remainingInstallment = LoanInstallment::where(
                'loan_id',
                $loan->id
            )
            ->where('status', 'pending')
            ->count();

            if ($totalInstallment > 0) {

                $progress = round(
                    ($paidInstallment / $totalInstallment) * 100
                );

            }

            $nextInstallment = LoanInstallment::where(
                'loan_id',
                $loan->id
            )
            ->where('status', 'pending')
            ->orderBy('due_date')
            ->first();

            /*
            |--------------------------------------------------------------------------
            | Tentukan status dashboard
            |--------------------------------------------------------------------------
            */

            if ($loan->status == 'pending') {

                $dashboardStatus = 'pending';

            } elseif ($loan->status == 'approved') {

                $dashboardStatus = 'approved';

            } elseif ($loan->status == 'paid') {

                $dashboardStatus = 'paid';

            } elseif ($loan->status == 'rejected') {

                $dashboardStatus = 'rejected';

            }

        }

        return view(
            'dashboard.index',
            compact(
                'loan',
                'hasLoan',
                'progress',
                'totalInstallment',
                'paidInstallment',
                'remainingInstallment',
                'nextInstallment',
                'dashboardStatus'
            )
        );
    }
}