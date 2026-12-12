<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\Loan; // Tambahkan ini agar Pinjaman tidak dummy
use App\Models\ShuPeriod; // Tambahkan ini untuk memperbaiki error "Undefined type"
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Ambil data simpanan (Sudah benar)
        $accounts = SavingsAccount::where('user_id', $userId)->get();
        $simpananPokok = (float) optional($accounts->firstWhere('savings_type', 'pokok'))->balance ?? 0;
        $simpananWajib = (float) optional($accounts->firstWhere('savings_type', 'wajib'))->balance ?? 0;
        $totalSimpanan = (float) $accounts->sum('balance');

        // 2. Ambil 5 transaksi terakhir
        $loanLists = Loan::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // 3. SELESAIKAN PINJAMAN: Ambil dari tabel loans
        // Menjumlahkan sisa hutang dari pinjaman yang sudah disetujui (APPROVED)
        $totalPinjaman = Loan::where('user_id', $userId)
            ->where('status', 'APPROVED')
            ->sum('remaining_balance');

        // 4. SELESAIKAN SHU: Ambil dari tabel shu_distributions
        // Menjumlahkan semua SHU yang diterima oleh user tersebut
        $totalShu = DB::table('shu_distributions')
            ->where('user_id', $userId)
            ->sum('total_shu') ?? 0;

        return view('user.dashboard', compact(
            'totalSimpanan',
            'simpananPokok',
            'simpananWajib',
            'loanLists',
            'totalPinjaman',
            'totalShu'
        ));
    }
}