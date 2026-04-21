<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model for homepage banner slides with headings, CTAs, and image.
 * 
 * @package App\Models
 */
class Banner extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'heading1',
        'heading2',
        'heading3',
        'cta1_text',
        'cta1_link',
        'cta2_text',
        'cta2_link',
        'image',
    ];
}
