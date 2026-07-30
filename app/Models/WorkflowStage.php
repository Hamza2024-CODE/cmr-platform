<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkflowStage extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name_ar', 'name_fr', 'stage_order',
        'required_role', 'auto_transition', 'active',
    ];

    protected $casts = [
        'auto_transition' => 'boolean',
        'active' => 'boolean',
        'stage_order' => 'integer',
    ];

    public function applicationWorkflows(): HasMany
    {
        return $this->hasMany(ApplicationWorkflow::class, 'current_stage_id');
    }

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('stage_order');
    }
}

