<?php

namespace App\Services;

use App\Models\Application;
use Illuminate\Support\Facades\DB;

class ReportBuilderService
{
    /**
     * Generate dynamic statistical report by Wilaya and Specialty.
     */
    public function generateNationalReport(int $campaignId): array
    {
        $statusBreakdown = Application::where('registration_campaign_id', $campaignId)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $wilayaBreakdown = Application::where('registration_campaign_id', $campaignId)
            ->join('wilayas', 'applications.wilaya_id', '=', 'wilayas.id')
            ->select('wilayas.id', 'wilayas.name_ar', 'wilayas.name_fr', DB::raw('COUNT(*) as candidate_count'))
            ->groupBy('wilayas.id', 'wilayas.name_ar', 'wilayas.name_fr')
            ->orderBy('candidate_count', 'desc')
            ->get();

        $specialtyBreakdown = Application::where('registration_campaign_id', $campaignId)
            ->join('specialites', 'applications.specialite_id', '=', 'specialites.id')
            ->select('specialites.code', 'specialites.name_ar', DB::raw('COUNT(*) as candidate_count'))
            ->groupBy('specialites.code', 'specialites.name_ar')
            ->orderBy('candidate_count', 'desc')
            ->get();

        return [
            'campaign_id' => $campaignId,
            'generated_at' => now()->toIso8601String(),
            'status_summary' => $statusBreakdown,
            'wilayas' => $wilayaBreakdown,
            'specialties' => $specialtyBreakdown,
        ];
    }
}
