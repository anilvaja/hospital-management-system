<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DischargeSummary extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'admission_id',
        'discharge_date',
        'discharge_type',
        'treatment_summary',
        'discharge_condition',
        'medications_on_discharge',
        'follow_up_instructions',
        'created_by',
    ];

    protected $casts = [
        'discharge_date' => 'datetime',
    ];

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }
}
