<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $table = 'destinations';

    protected $fillable = [
        'slug', 'country_code', 'flag', 'image',
        'name_en', 'name_fa', 'tagline_en', 'tagline_fa',
        'overview_en', 'overview_fa',
        'education_en', 'education_fa',
        'universities_en', 'universities_fa',
        'study_pathways_en', 'study_pathways_fa',
        'work_pathways_en', 'work_pathways_fa',
        'pr_pathways_en', 'pr_pathways_fa',
        'family_pathways_en', 'family_pathways_fa',
        'investment_pathways_en', 'investment_pathways_fa',
        'highlights_en', 'highlights_fa',
        'eligibility_en', 'eligibility_fa',
        'documents_en', 'documents_fa',
        'process_en', 'process_fa',
        'seo_title_en', 'seo_title_fa',
        'seo_description_en', 'seo_description_fa',
        'featured', 'published', 'sort_order',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'published' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}
