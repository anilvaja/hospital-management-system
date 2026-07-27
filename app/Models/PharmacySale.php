<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacySale extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'sale_number',
        'patient_id',
        'prescription_id',
        'sale_date',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'payment_status',
        'created_by',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PharmacySaleItem::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function prescription(): BelongsTo
    {
        return $this->belongsTo(Prescription::class);
    }
}
