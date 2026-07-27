<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'generic_name',
        'category_id',
        'manufacturer',
        'unit',
        'reorder_level',
        'hsn_code',
        'is_active',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class);
    }

    public function activeBatches(): HasMany
    {
        return $this->hasMany(MedicineBatch::class)
            ->where('quantity_in_stock', '>', 0)
            ->where('expiry_date', '>', now())
            ->orderBy('expiry_date', 'asc'); // FEFO: First Expiry First Out
    }

    public function getTotalStockAttribute(): int
    {
        return $this->batches()->sum('quantity_in_stock');
    }
}
