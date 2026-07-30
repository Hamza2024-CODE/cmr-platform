<?php

namespace App\Services;

use App\Models\Application;
use App\Models\User;
use App\Models\WorkflowStage;
use App\Models\WorkflowTransition;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class WorkflowService
{
    /**
     * Transition application to a new stage in the state machine.
     */
    public function transition(
        Application $application,
        WorkflowStage $toStage,
        User $actor,
        bool $isOverride = false,
        ?string $overrideReason = null
    ): WorkflowTransition {
        return DB::transaction(function () use ($application, $toStage, $actor, $isOverride, $overrideReason) {
            $workflow = $application->workflow;
            $currentStage = $workflow?->currentStage;

            // 1. Role validation unless administrative override
            if (! $isOverride && $toStage->required_role && ! $actor->hasRole($toStage->required_role) && ! $actor->isSuperAdmin()) {
                throw new RuntimeException(__('ليس لديك الصلاحية المطلوبة لنقل الطلب إلى مرحلة: ') . $toStage->name_ar);
            }

            // 2. State transition ordering check
            if (! $isOverride && $currentStage && $toStage->stage_order < $currentStage->stage_order) {
                throw new RuntimeException(__('لا يمكن إرجاع حالة الطلب إلى مرحلة سابقة بدون تفعيل التجاوز الإداري.'));
            }

            // 3. Record Transition Log
            $transition = WorkflowTransition::create([
                'application_id' => $application->id,
                'from_stage_id' => $currentStage?->id,
                'to_stage_id' => $toStage->id,
                'actor_id' => $actor->id,
                'is_override' => $isOverride,
                'override_reason' => $overrideReason,
            ]);

            // 4. Update Current Stage
            if ($workflow) {
                $workflow->update(['current_stage_id' => $toStage->id]);
            } else {
                $application->workflow()->create(['current_stage_id' => $toStage->id]);
            }

            // Log Audit
            AuditLogger::log(
                action: $isOverride ? 'workflow_override_transition' : 'workflow_transition',
                entityType: 'Application',
                entityId: $application->id,
                oldValues: ['stage_id' => $currentStage?->id, 'stage_code' => $currentStage?->code],
                newValues: ['stage_id' => $toStage->id, 'stage_code' => $toStage->code, 'is_override' => $isOverride]
            );

            return $transition;
        });
    }
}
