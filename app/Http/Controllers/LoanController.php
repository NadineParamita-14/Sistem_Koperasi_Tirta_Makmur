<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\PinjamanNotification;

class LoanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil data pinjaman beserta relasi setorannya
        $loans = \App\Models\Loan::with('payments')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        
        // Hitung statistik untuk kartu di bagian atas
        $pinjamanAktif = $loans->where('status', 'approved')->sum('principal_amount');
        $menungguPersetujuan = $loans->where('status', 'pending')->sum('principal_amount');
        
        // Total Sisa Hutang (Kartu Merah) otomatis menjumlahkan sisa tiap pinjaman
        $totalSisaHutang = $loans->where('status', 'approved')->sum(function($loan) {
            return $loan->remaining_amount; // Ini memanggil fungsi di Model tadi
        });

        return view('general.pinjaman', compact(
            'loans', 
            'pinjamanAktif', 
            'menungguPersetujuan', 
            'totalSisaHutang'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jumlah' => 'required|numeric|min:100000',
            'jangka_waktu' => 'required|integer',
            'jenis_pinjaman' => 'required|in:Panjang,Pendek,Tempo',
            'keterangan' => 'nullable|string'
        ]);

        $rate = ($request->jenis_pinjaman == 'Panjang') ? 1.2 : 2.0;
        
        if ($request->jenis_pinjaman === 'Tempo') {
            $totalJasa = $data['jumlah'] * 0.02; 
            $monthly = $data['jumlah'] + $totalJasa; 
        } else {
            $monthly = ($data['jumlah'] / $data['jangka_waktu']) + ($data['jumlah'] * ($rate / 100));
        }

        // 1. Simpan Data Pinjaman
        $loan = Loan::create([
            'user_id' => Auth::id(),
            'principal_amount' => $data['jumlah'],
            'interest_rate' => $rate,
            'term_months' => $data['jangka_waktu'],
            'monthly_payment' => $monthly,
            'remaining_balance' => $data['jumlah'],
            'status' => 'pending',
            'created_by' => Auth::id(),
            'type' => $request->jenis_pinjaman,
            'description' => $request->keterangan,
        ]);

        // 2. KIRIM NOTIFIKASI KE ADMIN
        $admins = User::where('role', 'admin')->get(); // Sesuaikan column role di tabel users Anda
        $notifData = [
            'title' => 'Permohonan Pinjaman Baru',
            'message' => Auth::user()->name . ' mengajukan pinjaman ' . $request->jenis_pinjaman . ' sebesar Rp ' . number_format($data['jumlah'], 0, ',', '.'),
            'status' => 'pending',
            'loan_id' => $loan->id
        ];

        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\PinjamanNotification($notifData));
        }

        return back()->with('status', 'Pengajuan pinjaman berhasil dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);
        $loan->update(['status' => $request->status]); // 'approved' atau 'rejected'

        // KIRIM NOTIFIKASI KE USER
        $user = $loan->user;
        $statusText = $request->status == 'approved' ? 'Disetujui' : 'Ditolak';
        
        $notifData = [
            'title' => 'Status Pinjaman: ' . $statusText,
            'message' => 'Pengajuan pinjaman Anda sebesar Rp ' . number_format($loan->principal_amount, 0, ',', '.') . ' telah ' . strtolower($statusText) . '.',
            'status' => $request->status,
            'loan_id' => $loan->id
        ];

        $user->notify(new \App\Notifications\PinjamanNotification($notifData));

        return back()->with('status', 'Status pinjaman berhasil diperbarui.');
    }
}