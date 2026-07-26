<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicineBatch extends Model
{
    protected $fillable = [
        'medicine_id',
        'batch_no',
        'expiry_date',
        'purchase_price',
        'mrp',
        'quantity_in_stock',
        'supplier_name',
        'purchased_at',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'purchased_at' => 'date',
    ];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class);
    }
}
