<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cheque extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_name',
        'amount_jd',
        'amount_fils',
        'currency',
        'paid_for',
        'cheque_date',
        'bank',
        'country',
        'line_type',
        'signatory_name',
        'font_type',
        'amount_in_words'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount_jd) . '.' . str_pad($this->amount_fils, 3, '0', STR_PAD_LEFT) . ' ' . $this->currency;
    }
}
