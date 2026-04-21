<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name',
        'founder_name',
        'company_logo',
        'favicon',
        'contact_numbers',
        'emails',
        'whatsapp_number',
        'address',
        'office_timing',
        'map_url',
        'facebook',
        'instagram',
        'twitter',
        'linkedin',
        'youtube',
        'google_analytics_code',
    ];

    protected $casts = [
        'contact_numbers' => 'array',
        'emails' => 'array',
    ];
}
