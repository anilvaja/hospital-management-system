<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DischargeSummary extends Model
{
    protected $fillable = [
        'admission_id',
        'final_diagnosis',
        'treatment_summary',
        'procedures_done',
        'condition_on_discharge',
        'discharge_date',
        'follow_up_instructions',
        'medicines_on_discharge',
        'prepared_by',
    ];

    protected $casts = [
        'discharge_date' => 'datetime',
        'medicines_on_discharge' => 'array',
    ];

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function preparedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prepared_by');
    }
}
