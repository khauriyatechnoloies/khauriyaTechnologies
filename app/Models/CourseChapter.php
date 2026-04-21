<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseChapter extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'topics',
        'order',
    ];

    protected $casts = [
        'topics' => 'array',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
