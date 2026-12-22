<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title_en',
        'title_fa',
        'excerpt_en',
        'excerpt_fa',
        'content_en',
        'content_fa',
        'image',
        'published',
        'status',
        'featured',
        'category_id',
        'category_name_en',
        'category_name_fa',
        'category_slug',
        'author',
        'reading_minutes',
        'published_at',
        'seo_title_en',
        'seo_title_fa',
        'seo_description_en',
        'seo_description_fa',
    ];

    protected $casts = [
        'published' => 'boolean',
        'featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
