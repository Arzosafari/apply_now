<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    use HasFactory;

    protected $table = 'experts';

    protected $fillable = [
        'slug', 'name', 'role_en', 'role_fa',
        'expertise_en', 'expertise_fa',
        'bio_en', 'bio_fa',
        'languages_en', 'languages_fa',
        'photo', 'linkedin_url', 'years_experience',
        'is_demo', 'published', 'sort_order',
    ];

    protected $casts = [
        'is_demo' => 'boolean',
        'published' => 'boolean',
        'sort_order' => 'integer',
        'languages_en' => 'array',
        'languages_fa' => 'array',
    ];

    protected function getPhotoAttribute($value)
    {
        if ($value && str_starts_with($value, '/uploads/')) {
            return '/storage' . $value;
        }
        if ($value && str_starts_with($value, 'http://localhost:4000/uploads/')) {
            return '/storage' . str_replace('http://localhost:4000', '', $value);
        }
        return $value;
    }
}
