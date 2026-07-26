<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'hospital_name',
        'hospital_email',
        'hospital_phone',
        'hospital_address',
        'logo_path',
        'tax_percentage',
        'currency_symbol',
        'currency_code',
        'timezone',
    ];
}
