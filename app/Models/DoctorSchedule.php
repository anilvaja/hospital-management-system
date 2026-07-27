<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSchedule extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'doctor_id',
        'day_of_week',
        'shift_name',
        'start_time',
        'end_time',
        'slot_duration_minutes',
        'is_active',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
