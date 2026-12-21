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

    protected $appends = ['country_display', 'course_type_display', 'languages'];

    public function getCountryDisplayAttribute()
    {
        $countries = [
            'germany' => 'Germany',
            'canada' => 'Canada',
            'australia' => 'Australia',
            'uk' => 'United Kingdom',
            'usa' => 'United States',
            'netherlands' => 'Netherlands',
            'france' => 'France',
            'sweden' => 'Sweden',
            'norway' => 'Norway',
            'finland' => 'Finland',
            'denmark' => 'Denmark',
            'switzerland' => 'Switzerland',
            'ireland' => 'Ireland',
            'new_zealand' => 'New Zealand',
            'singapore' => 'Singapore',
            'italy' => 'Italy',
        ];
        return $countries[$this->country] ?? ucfirst($this->country);
    }

    public function getCourseTypeDisplayAttribute()
    {
        if ($this->course_type === null) {
            return 'Other';
        }
        $types = [
            1 => 'Bachelor',
            2 => 'Master',
            3 => 'PhD',
            4 => 'Certificate',
            5 => 'Diploma',
            7 => 'Postgraduate',
            56 => 'Research',
        ];
        return $types[$this->course_type] ?? 'Course Type ' . $this->course_type;
    }

    public function getLanguagesAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return [];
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
