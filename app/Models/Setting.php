<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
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
