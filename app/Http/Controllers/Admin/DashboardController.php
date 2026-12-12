<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = User::where('role', 'member')->count();
        $anggotaAktif = User::where('role', 'member')->where('is_active', true)->count();
        $totalSimpanan = SavingsAccount::sum('balance');
        $totalPinjaman = Loan::where('status', 'approved')->sum('principal_amount');
        $totalTransaksi = SavingsTransaction::count();
        
        $loanRequests = Loan::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        $pendingCount = $loanRequests->count();

        $transaksiTerakhir = SavingsTransaction::with('account.user')
            ->latest('transaction_date')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAnggota',
            'anggotaAktif',
            'totalSimpanan',
            'totalPinjaman',
            'totalTransaksi',
            'transaksiTerakhir',
            'loanRequests',
            'pendingCount'
        ));
    }
}
