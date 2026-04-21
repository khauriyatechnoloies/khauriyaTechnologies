<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactForm extends Model
{
    protected $fillable = [
        'student_name',
        'email',
        'contact_number',
        'course_interested',
        'message',
        'status',
    ];
}
