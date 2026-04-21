<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'photo',       // image path
        'position',
        'social_links' // JSON field storing social links
    ];

    // Cast social_links to array automatically
    protected $casts = [
        'social_links' => 'array',
    ];

    /**
     * Get the teacher's photo URL or default image
     */
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('assets/images/instructor/default.jpg');
    }
}
