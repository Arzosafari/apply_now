<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'question',
        'answer',
        'published',
        'parent_id',
        'is_answer',
        'category',
    ];

    protected $casts = [
        'published' => 'boolean',
        'is_answer' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(FaqQuestion::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(FaqQuestion::class, 'parent_id')->where('is_answer', true);
    }
}
