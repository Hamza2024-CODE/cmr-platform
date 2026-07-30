<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementCandidate extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'distribution_run_id', 'application_id', 'institution_id',
        'score', 'rank', 'score_breakdown_json', 'rejection_reason', 'evaluated_at',
    ];

    protected $casts = [
        'score' => 'float',
        'rank' => 'integer',
        'score_breakdown_json' => 'array',
        'evaluated_at' => 'datetime',
    ];

    public function distributionRun(): BelongsTo
    {
        return $this->belongsTo(DistributionRun::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
