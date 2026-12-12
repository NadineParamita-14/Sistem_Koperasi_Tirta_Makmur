<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        
        $loans = Loan::with('user')
            ->when($q !== '', function($query) use ($q) {
                $query->whereHas('user', function($u) use ($q) {
                    $u->where('name', 'like', "%{$q}%")
                    ->orWhere('member_number', 'like', "%{$q}%");
                });
            })
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected', 'paid off')")
            ->latest()
            ->get();

        $pendingCount  = Loan::where('status', 'pending')->count();
        $activeLoanSum = Loan::where('status', 'approved')->sum('principal_amount');
        
        // Pastikan kolom ini sama dengan yang ada di migrasi/database Anda
        $totalDebt = Loan::where('status', 'approved')->get()->sum(function($loan) {
        return $loan->remaining_amount; // Menggunakan fungsi otomatis dari Model
        });

        return view('admin.kelola_pinjaman', compact(
            'loans', 
            'pendingCount', 
            'activeLoanSum', 
            'totalDebt', 
            'q'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        
        $data = $request->validate([
            'status' => 'required|in:approved,rejected'
        ]);

        $loan->update([
            'status'      => $data['status'],
            'approved_by' => Auth::id(),
            'approved_at' => now()
        ]);

        return back()->with('status', 'Status pinjaman berhasil diperbarui.');
    }

    public function pay(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'angsuran_pokok' => 'required|numeric',
            'angsuran_jasa' => 'required|numeric', 
        ]);

        $loan = \App\Models\Loan::findOrFail($request->loan_id);

        // 2. SIMPAN DATA KE TABEL LOAN_PAYMENTS (PENTING!)
        // Ini yang bikin angka "10x lagi" muncul secara real-time
        $payment = new \App\Models\LoanPayment();
        $payment->loan_id = $loan->id;
        $payment->angsuran_pokok = $request->angsuran_pokok;
        $payment->angsuran_jasa = $request->angsuran_jasa;
        $payment->tanggal_bayar = now();
        $payment->save();

        // 3. Update saldo sisa di tabel loans
        $loan->remaining_balance = $loan->remaining_balance - $request->angsuran_pokok;
        
        // Cek kelunasan
        if ($loan->remaining_balance < 500) {
            $loan->remaining_balance = 0;
            $loan->status = 'paid off'; 
        }
        
        $loan->save();

        return back()->with('status', 'Setoran berhasil dicatat dan saldo hutang diperbarui.');
    }

    public function storeForMember(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required',
            'principal_amount' => 'required|numeric',
            'type' => 'required',
            'term_months' => 'required|numeric',
        ]);

        // 2. Cari User Berdasarkan Nama Lengkap (Pencocokan Otomatis)
        $user = \App\Models\User::where('name', $request->name)->first();

        if (!$user) {
            return back()->with('error', 'Anggota dengan nama "' . $request->name . '" tidak ditemukan. Cek kembali penulisan nama lengkapnya.');
        }

        // 3. Tentukan Bunga berdasarkan tipe (Menyamakan dengan sistem user)
        $rate = ($request->type == 'Panjang') ? 1.2 : 2.0;
        
        // Hitung Angsuran Bulanan
        $monthly = ($request->principal_amount / $request->term_months) + ($request->principal_amount * ($rate / 100));

        // 4. Simpan ke Database
        \App\Models\Loan::create([
            'user_id'           => $user->id, // ID Anggota yang ditemukan
            'principal_amount'  => $request->principal_amount,
            'interest_rate'     => $rate,
            'term_months'       => $request->term_months,
            'monthly_payment'   => $monthly,
            'remaining_balance' => $request->principal_amount, // Sisa hutang awal
            'status'            => 'approved', // Admin yang input = Langsung Aktif
            'type'              => $request->type,
            'description'       => 'Diinput oleh Administrator',
            'approved_by'       => Auth::id(),
            'approved_at'       => now(),
        ]);

        return back()->with('status', 'Berhasil! Pinjaman telah ditambahkan ke akun ' . $user->name);
    }
}