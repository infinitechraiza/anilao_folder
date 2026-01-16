<?php
// Laravel Model for Diving Blog Posts
// Save as: app/Models/DivingBlogPost.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DivingBlogPost extends Model
{
    use HasFactory;

    protected $table = 'diving_blog_posts';

    protected $fillable = [
        'title',
        'description', 
        'content',
        'category',
        'video_url',
        'thumbnail_url',
        'duration',
        'views',
        'likes',
        'comments_count',
        'status'
    ];

    protected $casts = [
        'views' => 'integer',
        'likes' => 'integer', 
        'comments_count' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Scopes for filtering
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('content', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFormattedViewsAttribute()
    {
        return number_format($this->views);
    }

    public function getFormattedLikesAttribute()
    {
        return number_format($this->likes);
    }

    // Category labels
    public static function getCategoryLabels()
    {
        return [
            'scuba-diving' => 'Scuba Diving',
            'freediving' => 'Freediving',
            'underwater-photography' => 'Underwater Photography',
            'marine-life' => 'Marine Life',
            'dive-sites' => 'Dive Sites',
            'diving-equipment' => 'Diving Equipment',
            'diving-safety' => 'Diving Safety',
            'diving-courses' => 'Diving Courses'
        ];
    }

    public function getCategoryLabelAttribute()
    {
        $labels = self::getCategoryLabels();
        return $labels[$this->category] ?? $this->category;
    }
}
