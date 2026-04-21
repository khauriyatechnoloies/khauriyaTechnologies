<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Blog post model with categories, SEO fields, featured/published status.
 * 
 * @package App\Models
 */
class Blog extends Model
{
    protected $fillable = [
        'blog_category_id',
        'title',
        'slug',
        'short_description',
        'long_description',
        'image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Blog category relationship.
     */
    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /**
     * Comments on this blog post.
     */
    public function comments()
    {
        return $this->hasMany(BlogComment::class);
    }
}
