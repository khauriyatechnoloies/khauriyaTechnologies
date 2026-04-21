<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Core model for online courses with pricing, chapters, enrollments, SEO.
 * 
 * Supports categories, FAQs, testimonials, student relationships.
 * 
 * @package App\Models
 */
class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'course_category_id',
        'short_description',
        'long_description',
        'price',
        'level',
        'language',
        'start_date',
        'certificate',
        'duration',
        'tutor_name',
        'thumbnail',
        'total_enrollments',
        'rating',
        'rating_count',
        'demo_video',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'certificate' => 'boolean',
        'start_date' => 'date',
    ];

    /**
     * Course FAQs.
     */
    public function faqs()
    {
        return $this->hasMany(CourseFaq::class);
    }

    /**
     * Course testimonials.
     */
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    /**
     * Course category.
     */
    public function category()
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    /**
     * Use slug for routes.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Enrolled students via orders.
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'orders');
    }

    /**
     * Successful enrollments.
     */
    public function enrollments()
    {
        return $this->hasMany(Order::class, 'course_id')
            ->where('status', 'success');
    }

    /**
     * Course chapters.
     */
    public function chapters()
    {
        return $this->hasMany(CourseChapter::class);
    }

    /**
     * Accessor for total lecture count across chapters.
     */
    public function getLecturesCountAttribute()
    {
        return $this->chapters->sum(function ($chapter) {
            return count($chapter->topics ?? []);
        });
    }
}
