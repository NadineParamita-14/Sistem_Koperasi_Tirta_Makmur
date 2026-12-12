<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingsAccount extends Model
{
    protected $table = 'savings_accounts';

    protected $fillable = [
        'user_id',
        'savings_type', // pokok | wajib | (sukarela ada di DB tapi kita tidak pakai)
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        // ✅ sesuai DB: savings_account_id
        return $this->hasMany(SavingsTransaction::class, 'savings_account_id');
    }
}
