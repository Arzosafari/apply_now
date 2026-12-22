<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name_en',
        'name_fa',
        'description_en',
        'description_fa',
        'published',
        'sort_order',
    ];

    protected $casts = [
        'published' => 'boolean',
    ];
}
