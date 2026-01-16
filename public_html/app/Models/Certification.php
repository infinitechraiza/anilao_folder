<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'description',
        'prerequisites',
        'duration_days',
        'price',
        'min_age',
        'max_depth',
        'image',
    ];

    protected $casts = [
        'prerequisites' => 'array',
        'price' => 'decimal:2',
    ];

    public function applications()
    {
        return $this->hasMany(CertificationApplication::class);
    }
}
