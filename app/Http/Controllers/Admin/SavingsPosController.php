<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingsPosController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id'      => ['required', 'exists:users,id'],
            'savings_type' => ['required', 'in:pokok,wajib'], // ✅ cuma 2 jenis
            'amount'       => ['required', 'numeric', 'min:1'],
            'notes'        => ['nullable', 'string'],
        ]);

        $member = User::where('id', $data['user_id'])
            ->where('role', 'member')
            ->firstOrFail();

        DB::transaction(function () use ($data, $member) {

            $account = SavingsAccount::firstOrCreate(
                ['user_id' => $member->id, 'savings_type' => $data['savings_type']],
                ['balance' => 0]
            );

            // simpan transaksi (deposit saja)
            SavingsTransaction::create([
                'savings_account_id' => $account->id,
                'amount' => $data['amount'],
                'transaction_date' => now()->toDateString(),
                'created_by' => Auth::id(),
            ]);

            // update saldo
            $account->balance = $account->balance + $data['amount'];
            $account->save();
        });

        return back()->with('status', 'Setoran simpanan berhasil disimpan.');
    }

    public function index()
{
    return view('admin.kelola_simpanan'); 
}
}
