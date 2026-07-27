<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payslip extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'payslip_number',
        'staff_id',
        'month',
        'year',
        'basic_salary',
        'hra',
        'allowances',
        'deductions',
        'net_salary',
        'status',
        'paid_at',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
