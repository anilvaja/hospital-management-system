<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSlotOverride extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'doctor_id',
        'override_date',
        'slot_start_time',
        'slot_end_time',
        'is_blocked',
        'reason',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
