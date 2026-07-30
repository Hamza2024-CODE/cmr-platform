<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'step',
        'question_key',
        'title_ar',
        'type',
        'options',
        'is_required',
        'sort_order',
        'active',
    ];

    protected $casts = [
        'step' => 'integer',
        'options' => 'array',
        'is_required' => 'boolean',
        'sort_order' => 'integer',
        'active' => 'boolean',
    ];
}
