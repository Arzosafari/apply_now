<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'slug', 'category_en', 'category_fa', 'icon', 'image',
        'title_en', 'title_fa', 'short_en', 'short_fa',
        'description_en', 'description_fa',
        'eligibility_en', 'eligibility_fa',
        'documents_en', 'documents_fa',
        'process_en', 'process_fa',
        'benefits_en', 'benefits_fa',
        'faqs_en', 'faqs_fa',
        'timeline_en', 'timeline_fa',
        'seo_title_en', 'seo_title_fa',
        'seo_description_en', 'seo_description_fa',
        'featured', 'published', 'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'published' => 'boolean',
        'sort_order' => 'integer',
        'eligibility_en' => 'array',
        'eligibility_fa' => 'array',
        'documents_en' => 'array',
        'documents_fa' => 'array',
        'process_en' => 'array',
        'process_fa' => 'array',
        'benefits_en' => 'array',
        'benefits_fa' => 'array',
        'faqs_en' => 'array',
        'faqs_fa' => 'array',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    protected function getImageAttribute($value)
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
