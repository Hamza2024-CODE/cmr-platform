<?php

namespace App\Services;

use App\DTOs\ApplicantData;
use App\DTOs\ApplicationRegistrationData;
use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationWorkflow;
use App\Models\InstitutionSpecialite;
use App\Models\RegistrationCampaign;
use App\Models\WorkflowStage;
use App\Models\WorkflowTransition;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ApplicationService
{
    public function __construct(
        protected ApplicantService $applicantService
    ) {}

    /**
     * Register a new candidate application with atomic seat locking.
     */
    public function register(ApplicantData $applicantDto, ApplicationRegistrationData $appDto): Application
    {
        return DB::transaction(function () use ($applicantDto, $appDto) {
            // 1. Validate campaign is active
            $campaign = RegistrationCampaign::findOrFail($appDto->registrationCampaignId);
            if ($campaign->status !== \App\Enums\CampaignStatus::ACTIVE && $campaign->status->value !== 'active') {
                throw new RuntimeException(__('حملة التسجيل مغلقة حالياً.'));
            }

            // 1.5 Validate Candidate Age Eligibility against Specialty min_age & max_age
            $specialite = \App\Models\Specialite::find($appDto->specialiteId);
            if ($specialite && $applicantDto->dateOfBirth) {
                $dob = \Carbon\Carbon::parse($applicantDto->dateOfBirth);
                $age = (int) $dob->age;

                $maxAge = $specialite->max_age ?? 26;
                $minAge = $specialite->min_age ?? 16;

                if ($age > $maxAge) {
                    throw new RuntimeException("عذراً، السن الأقصى المسموح به للتسجيل في تخصص ({$specialite->name_ar}) هو {$maxAge} سنة (عمر المترشح الحالي: {$age} سنة).");
                }

                if ($age < $minAge) {
                    throw new RuntimeException("عذراً، السن الأدنى المسموح به للتسجيل في تخصص ({$specialite->name_ar}) هو {$minAge} سنة (عمر المترشح الحالي: {$age} سنة).");
                }
            }

            // 2. Find or create applicant
            $applicant = $this->applicantService->findOrCreateApplicant($applicantDto);

            // 3. Prevent duplicate application for same campaign
            $existingApp = Application::where('applicant_id', $applicant->id)
                ->where('registration_campaign_id', $campaign->id)
                ->first();

            if ($existingApp) {
                throw new RuntimeException(__('تم تقديم طلب تسجيل مسبقاً لهذه الحملة. رقم التتبع: ') . $existingApp->tracking_number);
            }

            // 4. Concurrency & Seat Capacity Control with row lock
            $instSpec = InstitutionSpecialite::where('institution_id', $appDto->institutionId)
                ->where('specialite_id', $appDto->specialiteId)
                ->where('active', true)
                ->lockForUpdate()
                ->first();

            if (! $instSpec) {
                throw new RuntimeException(__('التخصص غير متاح في المؤسسة المحددة.'));
            }

            if ($instSpec->available_seats <= 0) {
                throw new RuntimeException(__('عذراً، المقاعد المتاحة في هذا التخصص مكتملة.'));
            }

            // Decrement available seat count atomically
            $instSpec->decrement('available_seats');

            // 5. Generate tracking number (e.g., SAN3A-2026-04-12345)
            $trackingNumber = 'SAN3A-' . date('Y') . '-' . str_pad($appDto->wilayaId, 2, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(6));

            // 6. Create Application record
            $application = Application::create([
                'public_id' => (string) Str::uuid(),
                'applicant_id' => $applicant->id,
                'registration_campaign_id' => $campaign->id,
                'tracking_number' => $trackingNumber,
                'wilaya_id' => $appDto->wilayaId,
                'specialite_id' => $appDto->specialiteId,
                'status' => ApplicationStatus::PENDING,
            ]);

            // 7. Initialise Workflow State Machine
            $initialStage = WorkflowStage::where('code', 'submitted')->first()
                ?? WorkflowStage::create([
                    'code' => 'submitted',
                    'name_ar' => 'تم تقديم الطلب',
                    'name_fr' => 'Candidature Soumise',
                    'stage_order' => 1,
                    'active' => true,
                ]);

            ApplicationWorkflow::create([
                'application_id' => $application->id,
                'current_stage_id' => $initialStage->id,
            ]);

            WorkflowTransition::create([
                'application_id' => $application->id,
                'from_stage_id' => null,
                'to_stage_id' => $initialStage->id,
                'actor_id' => null,
            ]);

            // Log Audit
            AuditLogger::log(
                action: 'application_registered',
                entityType: 'Application',
                entityId: $application->id,
                newValues: [
                    'tracking_number' => $trackingNumber,
                    'wilaya_id' => $appDto->wilayaId,
                    'specialite_id' => $appDto->specialiteId,
                ]
            );

            return $application;
        });
    }

    /**
     * Cancel application and release reserved seat back to capacity pool.
     */
    public function cancel(Application $application, ?string $reason = null): Application
    {
        return DB::transaction(function () use ($application, $reason) {
            if ($application->status === ApplicationStatus::CANCELLED) {
                return $application;
            }

            // Restore seat capacity if assigned or pending
            if (in_array($application->status, [ApplicationStatus::PENDING, ApplicationStatus::ACCEPTED], true)) {
                $instSpec = InstitutionSpecialite::where('specialite_id', $application->specialite_id)
                    ->whereHas('institution', fn ($q) => $q->where('wilaya_id', $application->wilaya_id))
                    ->lockForUpdate()
                    ->first();

                if ($instSpec) {
                    $instSpec->increment('available_seats');
                }
            }

            $application->update([
                'status' => ApplicationStatus::CANCELLED,
            ]);

            AuditLogger::log(
                action: 'application_cancelled',
                entityType: 'Application',
                entityId: $application->id,
                newValues: ['reason' => $reason]
            );

            return $application;
        });
    }
}
