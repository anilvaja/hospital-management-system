<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSlotOverride extends Model
{
    protected $fillable = [
        'doctor_id',
        'override_date',
        'slot_start_time',
        'slot_end_time',
        'type',
        'reason',
    ];

    protected $casts = [
        'override_date' => 'date',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
