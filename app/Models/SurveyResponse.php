<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id',
        'campaign_id',
        'gender',
        'wilaya_id',
        'specialite_name',
        'age_group',
        'current_status',
        'education_level',
        'referral_source',
        'ratings',
        'impact_answers',
        'overall_score',
        'recommend',
        'suggested_period',
        'positive_notes',
        'improvement_notes',
        'difficulties_notes',
        'completion_time_seconds',
        'user_agent_hash',
        'ip_hash',
        'submitted_at',
    ];

    protected $casts = [
        'ratings' => 'array',
        'impact_answers' => 'array',
        'overall_score' => 'integer',
        'completion_time_seconds' => 'integer',
        'submitted_at' => 'datetime',
    ];

    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }
}
