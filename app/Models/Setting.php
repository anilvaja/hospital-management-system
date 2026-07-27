<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'hospital_name',
        'tagline',
        'hospital_email',
        'hospital_phone',
        'hospital_address',
        'logo_path',
        'primary_color',
        'secondary_color',
        'accent_color',
        'theme_preset',
        'tax_percentage',
        'currency_symbol',
        'currency_code',
        'timezone',
    ];
}
