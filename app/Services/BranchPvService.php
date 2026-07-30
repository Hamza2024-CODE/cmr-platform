<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BranchOpeningPv;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class BranchPvService
{
    /**
     * Verify that the user is authorized to manage/issue PVs for this branch.
     * Wilaya managers can only access branches belonging to institutions in their Wilaya.
     */
    public function authorizeBranch(User $user, Branch $branch): void
    {
        if ($user->wilaya_id !== null && $branch->institution->wilaya_id !== $user->wilaya_id) {
            throw new AuthorizationException('غير مصرح لك بإدارة أو إصدار محاضر لمؤسسات خارج نطاق ولايتك.');
        }
    }

    /**
     * Retrieve all trainees (placements) assigned to this specific branch.
     */
    public function getBranchTrainees(Branch $branch): Collection
    {
        return $branch->placements()
            ->with(['application.applicant', 'institution', 'specialite'])
            ->get();
    }

    /**
     * Server-side strict calculation of trainee statistics.
     * Ignore any stats passed from frontend input.
     */
    public function calculateStatistics(Collection $trainees): array
    {
        $total = $trainees->count();
        $female = $trainees->filter(function ($placement) {
            return strtoupper($placement->application?->applicant?->gender ?? '') === 'F';
        })->count();

        return [
            'total' => $total,
            'female' => $female,
        ];
    }

    /**
     * Generate historical immutable snapshot data at generation time.
     */
    public function createSnapshot(Branch $branch, Collection $trainees, array $stats): array
    {
        $traineesList = $trainees->values()->map(function ($placement, $index) {
            $applicant = $placement->application?->applicant;
            return [
                'index' => $index + 1,
                'registration_number' => $placement->application?->tracking_number ?? ('REG-' . str_pad($placement->id, 5, '0', STR_PAD_LEFT)),
                'nin_last4' => $applicant?->nin_last4 ?? '----',
                'last_name' => $applicant?->nom_ar ?? '',
                'first_name' => $applicant?->prenom_ar ?? '',
                'birth_date' => $applicant?->date_of_birth?->format('Y-m-d') ?? '',
                'birth_place' => $placement->application?->wilaya?->name_ar ?? '',
                'education_level' => 'الثالثة ثانوي',
            ];
        })->toArray();

        return [
            'institution' => [
                'id' => $branch->institution->id,
                'name_ar' => $branch->institution->name_ar,
                'name_fr' => $branch->institution->name_fr,
                'code' => $branch->institution->code,
                'address' => $branch->institution->address,
            ],
            'wilaya' => [
                'id' => $branch->institution->wilaya_id,
                'name_ar' => $branch->institution->wilaya?->name_ar ?? 'الجزائر',
                'code' => $branch->institution->wilaya?->code ?? '16',
            ],
            'specialite' => [
                'id' => $branch->specialite->id,
                'name_ar' => $branch->specialite->name_ar,
                'name_fr' => $branch->specialite->name_fr,
                'code' => $branch->specialite->code,
            ],
            'branch' => [
                'id' => $branch->id,
                'code' => $branch->code,
                'name' => $branch->name,
                'capacity' => $branch->capacity,
            ],
            'statistics' => $stats,
            'trainees' => $traineesList,
            'generated_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Create and persist BranchOpeningPv with server-calculated telemetry and snapshot.
     */
    public function createPv(User $user, Branch $branch, array $validatedData): BranchOpeningPv
    {
        $this->authorizeBranch($user, $branch);

        $trainees = $this->getBranchTrainees($branch);
        $stats = $this->calculateStatistics($trainees);
        $snapshot = $this->createSnapshot($branch, $trainees, $stats);

        $pv = BranchOpeningPv::create([
            'branch_id' => $branch->id,
            'institution_id' => $branch->institution_id,
            'specialite_id' => $branch->specialite_id,
            'wilaya_id' => $branch->institution->wilaya_id,
            'academic_year_id' => $branch->academic_year_id,
            'pv_number' => $validatedData['pv_number'],
            'pv_date' => $validatedData['pv_date'],
            'qualification_level' => $validatedData['qualification_level'] ?? 'الخامس',
            'training_start_date' => $validatedData['training_start_date'],
            'training_end_date' => $validatedData['training_end_date'],
            'training_organization_mode' => $validatedData['training_organization_mode'] ?? 'حضوري',
            'management_mode' => $validatedData['management_mode'] ?? 'عادي',
            'branch_manager' => $validatedData['branch_manager'] ?? null,
            'foreign_trainees_count' => (int) ($validatedData['foreign_trainees_count'] ?? 0),
            'special_needs_count' => (int) ($validatedData['special_needs_count'] ?? 0),
            'total_trainees' => $stats['total'],
            'female_trainees' => $stats['female'],
            'snapshot_data' => $snapshot,
            'status' => 'approved',
            'created_by' => $user->id,
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        Log::info('BRANCH_PV_CREATED', [
            'pv_id' => $pv->id,
            'public_id' => $pv->public_id,
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'total_trainees' => $stats['total'],
            'female_trainees' => $stats['female'],
        ]);

        return $pv;
    }
}
