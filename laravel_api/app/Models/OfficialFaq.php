<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficialFaq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_en',
        'question_fa',
        'answer_en',
        'answer_fa',
        'category',
        'published',
        'sort_order',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];
}
