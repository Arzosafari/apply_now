<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoTestimonial extends Model
{
    use HasFactory;

    protected $table = 'video_testimonials';

    protected $fillable = [
        'name', 'country', 'service_en', 'service_fa',
        'description_en', 'description_fa',
        'video_url', 'video_file', 'thumbnail',
        'published', 'sort_order',
    ];

    protected $casts = [
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];
}
