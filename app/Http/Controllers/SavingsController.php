<?php

namespace App\Http\Controllers;

use App\Models\SavingsAccount;
use Illuminate\Support\Facades\Auth;

class SavingsController extends Controller
{
    public function index()
    {
        $accounts = SavingsAccount::with(['transactions' => function($q){
                $q->orderByDesc('transaction_date');
            }])
            ->where('user_id', Auth::id())
            ->get();

        return view('general.simpanan', compact('accounts'));
    }
}
