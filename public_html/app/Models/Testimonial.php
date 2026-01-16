<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'location',
        'diving_experience',
        'rating',
        'testimonial',
        'course_taken',
        'status',
        'ip_address',
        'user_agent',
        'moderated_at',
    ];

    protected $casts = [
        'rating' => 'integer',
        'moderated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $hidden = [
        'ip_address',
        'user_agent',
        'email', // Hide email in public API responses
    ];

    /**
     * Scope to get only approved testimonials
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get testimonials by rating
     */
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Scope to get testimonials by diving experience
     */
    public function scopeByExperience($query, $experience)
    {
        return $query->where('diving_experience', $experience);
    }

    /**
     * Get the diving experience level display name
     */
    public function getDivingExperienceDisplayAttribute()
    {
        $levels = [
            'beginner' => 'Beginner (0-10 dives)',
            'intermediate' => 'Intermediate (11-50 dives)',
            'advanced' => 'Advanced (51-100 dives)',
            'expert' => 'Expert (100+ dives)',
        ];

        return $levels[$this->diving_experience] ?? $this->diving_experience;
    }

    /**
     * Get the status display name
     */
    public function getStatusDisplayAttribute()
    {
        $statuses = [
            'pending' => 'Pending Review',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
        ];

        return $statuses[$this->status] ?? $this->status;
    }

    /**
     * Get the star rating as HTML
     */
    public function getStarRatingAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->rating ? '★' : '☆';
        }
        return $stars;
    }
}
