<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    protected $fillable = [
        'staff_id',
        'basic',
        'hra',
        'allowances',
        'deductions_fixed',
        'effective_from',
    ];

    protected $casts = [
        'effective_from' => 'date',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
