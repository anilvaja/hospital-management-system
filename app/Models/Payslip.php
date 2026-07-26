<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payslip extends Model
{
    protected $fillable = [
        'staff_id',
        'month',
        'year',
        'basic',
        'allowances',
        'deductions',
        'leaves_deducted_amount',
        'net_pay',
        'generated_at',
        'status',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
