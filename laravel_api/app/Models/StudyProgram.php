<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $table = 'study_programs';

    protected $fillable = [
        'external_id', 'slug', 'country', 'data_source',
        'course_name', 'course_name_short', 'academy', 'city',
        'languages', 'language_level_german', 'language_level_english',
        'subject', 'tuition_fees', 'programme_duration',
        'beginning', 'application_deadline', 'cost_string',
        'course_type', 'is_elearning', 'is_complete_online_possible',
        'financial_support', 'structured_research',
        'support_international_students', 'link', 'image',
        'request_language', 'description', 'admission_requirements',
        'language_requirements', 'application_documents',
        'living_costs', 'scholarship_info', 'contact_info',
        'published', 'featured',
    ];

    protected $casts = [
        'languages' => 'array',
        'language_level_german' => 'array',
        'language_level_english' => 'array',
        'financial_support' => 'array',
        'support_international_students' => 'array',
        'course_type' => 'integer',
        'is_elearning' => 'boolean',
        'is_complete_online_possible' => 'boolean',
        'structured_research' => 'boolean',
        'published' => 'boolean',
        'featured' => 'boolean',
    ];
}
