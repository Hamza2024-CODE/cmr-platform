<?php

namespace App\Models;

use App\Enums\PlacementStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Placement extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_run_id', 'application_id', 'institution_id',
        'specialite_id', 'branch_id', 'assigned_at', 'joining_at', 'status', 'notes',
        'practical_score', 'score_recorded_at', 'supervisor_notes',
    ];

    protected $casts = [
        'status'             => PlacementStatus::class,
        'assigned_at'        => 'datetime',
        'joining_at'         => 'datetime',
        'practical_score'    => 'decimal:2',
        'score_recorded_at'  => 'date',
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

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
