<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingsAdminController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $rows = User::query()
            ->where('role', 'member')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('member_number', 'like', "%{$q}%");
                });
            })
            ->leftJoin('savings_accounts as sa', 'sa.user_id', '=', 'users.id')
            ->select([
                'users.id',
                'users.name',
                'users.email',
                'users.member_number',
                'users.is_active',
                DB::raw("COALESCE(SUM(CASE WHEN sa.savings_type='pokok' THEN sa.balance ELSE 0 END),0) as pokok"),
                DB::raw("COALESCE(SUM(CASE WHEN sa.savings_type='wajib' THEN sa.balance ELSE 0 END),0) as wajib"),
                DB::raw("COALESCE(SUM(sa.balance),0) as total_simpanan"),
            ])
            ->groupBy('users.id', 'users.name', 'users.email', 'users.member_number', 'users.is_active')
            ->orderBy('users.name')
            ->get();

        $totalAnggota = $rows->count();

        return view('admin.kelola_simpanan', compact('rows', 'q', 'totalAnggota'));
    }

    public function deposit(Request $request)
    {
        $data = $request->validate([
            'user_id'      => ['required', 'exists:users,id'],
            'savings_type' => ['required', 'in:pokok,wajib'],
            'amount'       => ['required', 'numeric', 'min:1'],
            'notes'        => ['nullable', 'string', 'max:255'],
        ]);

        $member = User::where('id', $data['user_id'])
            ->where('role', 'member')
            ->firstOrFail();

        if (!$member->is_active) {
            return response()->json([
                'ok' => false,
                'message' => 'Anggota nonaktif, tidak bisa input setoran.',
            ], 422);
        }

        $result = DB::transaction(function () use ($data, $member) {
            $account = SavingsAccount::firstOrCreate(
                ['user_id' => $member->id, 'savings_type' => $data['savings_type']],
                ['balance' => 0]
            );

            $tx = new SavingsTransaction();
            $tx->savings_account_id = $account->id;       // ✅ pakai savings_account_id
            $tx->transaction_type   = 'deposit';          // ✅ no withdrawal
            $tx->amount             = $data['amount'];
            $tx->transaction_date   = now();
            $tx->processed_by       = Auth::id();       // ✅ pastikan kolomnya processed_by
            $tx->notes              = $data['notes'] ?? null;
            $tx->save();

            $account->balance = $account->balance + $data['amount'];
            $account->save();

            // hitung ulang ringkasan member (pokok/wajib/total)
            $summary = SavingsAccount::where('user_id', $member->id)
                ->selectRaw("
                    COALESCE(SUM(CASE WHEN savings_type='pokok' THEN balance ELSE 0 END),0) as pokok,
                    COALESCE(SUM(CASE WHEN savings_type='wajib' THEN balance ELSE 0 END),0) as wajib,
                    COALESCE(SUM(balance),0) as total
                ")
                ->first();

            return [
                'pokok' => (float) $summary->pokok,
                'wajib' => (float) $summary->wajib,
                'total' => (float) $summary->total,
            ];
        });

        session()->flash('status', 'Setoran simpanan berhasil disimpan!');

        return response()->json([
            'ok' => true,
            'message' => 'Setoran berhasil disimpan.',
            'data' => $result,
        ]);
    }
}
