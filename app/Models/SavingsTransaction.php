<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingsTransaction extends Model
{
    protected $table = 'savings_transactions';

    protected $fillable = [
        'savings_account_id',
        'amount',
        'transaction_date',
        'created_by', // admin_id
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function account()
    {
        return $this->belongsTo(SavingsAccount::class, 'savings_account_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
