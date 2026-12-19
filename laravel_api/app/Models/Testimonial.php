<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $table = 'testimonials';

    protected $fillable = [
        'name', 'country', 'service_en', 'service_fa',
        'quote_en', 'quote_fa', 'photo', 'rating',
        'is_demo', 'published', 'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_demo' => 'boolean',
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];
}
