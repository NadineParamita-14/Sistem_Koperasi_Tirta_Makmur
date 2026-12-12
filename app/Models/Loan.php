<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'principal_amount',
        'interest_rate',
        'term_months',
        'monthly_payment',
        'status',
        'remaining_balance',
        'approved_by',
        'approved_at',
        'created_by',
        'type',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments() {
        return $this->hasMany(LoanPayment::class, 'loan_id');
    }

    public function getRemainingAmountAttribute() {
        $totalBayarPokok = $this->payments->sum('angsuran_pokok');
        $sisa = $this->principal_amount - $totalBayarPokok;
        if ($sisa < 500) {
            return 0;
        }
        
        return $sisa;
    }

    public function getRemainingTenorAttribute() {
        $timesPaid = $this->payments->count();
        
        if ($this->type === 'Tempo') {
            return ($timesPaid >= 1) ? 0 : 1;
        }
        
        return max(0, $this->term_months - $timesPaid);
    }
}