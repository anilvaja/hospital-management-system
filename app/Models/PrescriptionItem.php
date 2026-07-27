<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrescriptionItem extends Model
{
    protected $fillable = [
        'prescription_id',
        'medicine_id',
        'custom_medicine_name',
        'dosage',
        'duration_days',
        'instructions',
        'quantity',
        'is_dispensed',
    ];

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }

    /**
     * Get effective medicine name (inventory medicine name or custom outside medicine name).
     */
    public function getMedicineNameAttribute(): string
    {
        return $this->medicine?->name ?? $this->custom_medicine_name ?? 'Custom Medicine';
    }
}
