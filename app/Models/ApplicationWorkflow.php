<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationWorkflow extends Model
{
    use HasFactory;

    protected $fillable = ['application_id', 'current_stage_id'];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function currentStage(): BelongsTo
    {
        return $this->belongsTo(WorkflowStage::class, 'current_stage_id');
    }
}
