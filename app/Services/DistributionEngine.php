<?php

namespace App\Services;

use App\Enums\DistributionRunStatus;
use App\Enums\PlacementStatus;
use App\Models\Application;
use App\Models\DistributionRun;
use App\Models\InstitutionSpecialite;
use App\Models\Placement;
use App\Models\PlacementCandidate;
use App\Models\RegistrationCampaign;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DistributionEngine
{
    /**
     * Execute deterministic smart distribution algorithm for a campaign.
     */
    public function executeRun(RegistrationCampaign $campaign): DistributionRun
    {
        return DB::transaction(function () use ($campaign) {
            $runNumber = 'RUN-' . date('Ymd') . '-' . strtoupper(Str::random(6));
            $configSnapshot = [
                'algorithm_version' => '1.0.0',
                'ruleset_version' => '2026.07',
                'wilaya_match_weight' => 20.0,
                'executed_at' => now()->toIso8601String(),
            ];

            // 1. Create Distribution Run Entry
            $run = DistributionRun::create([
                'run_number' => $runNumber,
                'registration_campaign_id' => $campaign->id,
                'algorithm_version' => '1.0.0',
                'ruleset_version' => '2026.07',
                'input_snapshot_hash' => hash('sha256', json_encode($configSnapshot)),
                'configuration_snapshot' => $configSnapshot,
                'status' => DistributionRunStatus::RUNNING,
                'started_at' => now(),
            ]);

            // 2. Fetch pending applications for this campaign
            $applications = Application::where('registration_campaign_id', $campaign->id)
                ->where('status', 'pending')
                ->with(['applicant', 'specialite'])
                ->get();

            foreach ($applications as $app) {
                // Find matching institutions for applicant's chosen specialty
                $instSpecs = InstitutionSpecialite::where('specialite_id', $app->specialite_id)
                    ->where('active', true)
                    ->where('available_seats', '>', 0)
                    ->with('institution')
                    ->get();

                $scoredCandidates = [];

                foreach ($instSpecs as $instSpec) {
                    $score = 100.00;
                    $reasons = [];

                    // Geographic match bonus
                    if ((int) $instSpec->institution->wilaya_id === (int) $app->wilaya_id) {
                        $score += 20.00;
                        $reasons[] = 'Wilaya proximity match (+20)';
                    }

                    $scoredCandidates[] = [
                        'institution_id' => $instSpec->institution_id,
                        'inst_spec' => $instSpec,
                        'score' => $score,
                        'breakdown' => $reasons,
                    ];
                }

                // Sort by highest score
                usort($scoredCandidates, fn ($a, $b) => $b['score'] <=> $a['score']);

                $rank = 1;
                $assigned = false;

                foreach ($scoredCandidates as $candidate) {
                    PlacementCandidate::create([
                        'distribution_run_id' => $run->id,
                        'application_id' => $app->id,
                        'institution_id' => $candidate['institution_id'],
                        'score' => $candidate['score'],
                        'rank' => $rank++,
                        'score_breakdown_json' => $candidate['breakdown'],
                    ]);

                    // Assign top rank if seats available and not yet assigned in this run
                    if (! $assigned) {
                        /** @var InstitutionSpecialite $lockedInstSpec */
                        $lockedInstSpec = InstitutionSpecialite::where('id', $candidate['inst_spec']->id)
                            ->lockForUpdate()
                            ->first();

                        if ($lockedInstSpec && $lockedInstSpec->available_seats > 0) {
                            $lockedInstSpec->decrement('available_seats');

                            Placement::create([
                                'distribution_run_id' => $run->id,
                                'application_id' => $app->id,
                                'institution_id' => $candidate['institution_id'],
                                'specialite_id' => $app->specialite_id,
                                'assigned_at' => now(),
                                'status' => PlacementStatus::PROVISIONAL,
                            ]);

                            $app->update(['status' => 'assigned']);
                            $assigned = true;
                        }
                    }
                }
            }

            // 3. Complete Run
            $run->update([
                'status' => DistributionRunStatus::COMPLETED,
                'completed_at' => now(),
            ]);

            AuditLogger::log(
                action: 'distribution_run_completed',
                entityType: 'DistributionRun',
                entityId: $run->id,
                newValues: ['run_number' => $runNumber, 'processed_count' => $applications->count()]
            );

            return $run;
        });
    }
}
