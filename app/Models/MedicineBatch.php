<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineBatch extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'medicine_id',
        'batch_number',
        'expiry_date',
        'purchase_price',
        'mrp',
        'sale_price',
        'quantity_received',
        'quantity_in_stock',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
