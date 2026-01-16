<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CertificationApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'certification_id',
        'preferred_start_date',
        'diving_experience_years',
        'total_dives',
        'deepest_dive',
        'last_dive_date',
        'medical_conditions',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'payment_method',
        'screenshot_payment',
        'status',
        'instructor_notes',
    ];

    protected $casts = [
        'preferred_start_date' => 'date',
        'last_dive_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function certification()
    {
        return $this->belongsTo(Certification::class);
    }
    
}
