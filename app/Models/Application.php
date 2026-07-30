<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Models\Scopes\WilayaScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'applicant_id', 'registration_campaign_id',
        'tracking_number', 'wilaya_id', 'specialite_id',
        'status', 'rejection_reason', 'rejection_type', 'verification_token_hash',
    ];

    protected $casts = [
        'status' => ApplicationStatus::class,
    ];

    protected static function booted(): void
    {
        // Apply WilayaScope for non-admin users
        static::addGlobalScope(new WilayaScope());
    }

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(RegistrationCampaign::class, 'registration_campaign_id');
    }

    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    public function workflow(): HasOne
    {
        return $this->hasOne(ApplicationWorkflow::class);
    }

    public function workflowTransitions(): HasMany
    {
        return $this->hasMany(WorkflowTransition::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function placement(): HasOne
    {
        return $this->hasOne(Placement::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    public function scopeForCampaign($query, int $campaignId)
    {
        return $query->where('registration_campaign_id', $campaignId);
    }

    public function scopeByStatus($query, ApplicationStatus $status)
    {
        return $query->where('status', $status->value);
    }

    public function scopePending($query)
    {
        return $query->where('status', ApplicationStatus::PENDING->value);
    }

    public function scopeAccepted($query)
    {
        return $query->where('status', ApplicationStatus::ACCEPTED->value);
    }
}
