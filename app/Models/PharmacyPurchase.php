<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PharmacyPurchase extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'purchase_number',
        'supplier_name',
        'invoice_number',
        'purchase_date',
        'total_amount',
        'notes',
        'created_by',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PharmacyPurchaseItem::class);
    }
}
