<?php

namespace App\Models;

use App\Enums\CampaignStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegistrationCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id', 'code', 'name_ar', 'name_fr',
        'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => CampaignStatus::class,
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'registration_campaign_id');
    }

    public function distributionRuns(): HasMany
    {
        return $this->hasMany(DistributionRun::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', CampaignStatus::ACTIVE->value);
    }

    public function isOpen(): bool
    {
        return $this->status === CampaignStatus::ACTIVE
            && now()->between($this->start_date, $this->end_date);
    }
}
