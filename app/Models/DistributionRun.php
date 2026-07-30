<?php

namespace App\Models;

use App\Enums\DistributionRunStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DistributionRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'run_number', 'registration_campaign_id', 'algorithm_version',
        'ruleset_version', 'input_snapshot_hash', 'configuration_snapshot',
        'status', 'started_at', 'completed_at',
    ];

    protected $casts = [
        'configuration_snapshot' => 'array',
        'status' => DistributionRunStatus::class,
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(RegistrationCampaign::class, 'registration_campaign_id');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(PlacementCandidate::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function isRunning(): bool
    {
        return $this->status === DistributionRunStatus::RUNNING;
    }
}
