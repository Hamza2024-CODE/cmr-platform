<?php

namespace App\Services;

use App\Models\SurveyResponse;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SurveyService
{
    /**
     * Process survey submission with security hashing & idempotency check.
     */
    public function processSubmission(array $data, Request $request): SurveyResponse
    {
        $idempotencyKey = $request->header('X-Idempotency-Key') ?? $request->input('idempotency_key');
        
        if ($idempotencyKey) {
            $cacheKey = 'survey_idem_' . md5($idempotencyKey);
            $existingId = Cache::get($cacheKey);

            if ($existingId) {
                $existingResponse = SurveyResponse::find($existingId);
                if ($existingResponse) {
                    return $existingResponse;
                }
            }
        }

        $ip = $request->ip() ?? '127.0.0.1';
        $userAgent = $request->userAgent() ?? 'unknown';
        $ipHash = hash('sha256', $ip . config('app.key', 'san3a_secret'));
        $uaHash = hash('sha256', $userAgent);

        $response = SurveyResponse::create([
            'public_id'               => (string) Str::uuid(),
            'campaign_id'             => 'san3a-2026',
            'gender'                  => $data['gender'],
            'wilaya_id'               => $data['wilaya_id'],
            'specialite_name'        => $data['specialite_name'],
            'age_group'               => $data['age_group'],
            'current_status'          => $data['current_status'],
            'education_level'         => $data['education_level'],
            'referral_source'         => $data['referral_source'],
            'ratings'                 => $data['ratings'],
            'impact_answers'          => $data['impact_answers'],
            'overall_score'           => $data['overall_score'],
            'recommend'               => $data['recommend'],
            'suggested_period'        => $data['suggested_period'] ?? null,
            'positive_notes'          => $data['positive_notes'] ?? null,
            'improvement_notes'       => $data['improvement_notes'] ?? null,
            'difficulties_notes'      => $data['difficulties_notes'] ?? null,
            'completion_time_seconds' => $data['completion_time_seconds'] ?? 0,
            'user_agent_hash'         => $uaHash,
            'ip_hash'                 => $ipHash,
            'submitted_at'            => now(),
        ]);

        if ($idempotencyKey) {
            Cache::put('survey_idem_' . md5($idempotencyKey), $response->id, now()->addHours(24));
        }

        return $response;
    }

    /**
     * Compute analytics statistics and breakdowns for Admin Dashboard.
     */
    public function getAnalyticsData(): array
    {
        $totalResponses = SurveyResponse::count();

        if ($totalResponses === 0) {
            return [
                'total_participants' => 0,
                'avg_rating_5'       => 0,
                'avg_score_10'       => 0,
                'recommend_percent'  => 0,
                'criteria_averages'  => [],
                'referral_sources'   => [],
                'wilaya_breakdown'   => [],
                'specialite_breakdown' => [],
                'age_groups'         => [],
                'recent_responses'   => [],
            ];
        }

        $avgScore10 = SurveyResponse::avg('overall_score') ?? 0;
        $recommendCount = SurveyResponse::where('recommend', 'yes')->count();
        $recommendPercent = ($totalResponses > 0) ? round(($recommendCount / $totalResponses) * 100, 1) : 0;

        // Calculate average for each of the 9 rating criteria
        $criteriaKeys = [
            'rating_content' => 'محتوى التكوين',
            'rating_instructor_tech' => 'الكفاءة التقنية للمكون',
            'rating_knowledge_transfer' => 'نقل المعارف والمهارات',
            'rating_time_punctuality' => 'احترام الوقت والبرنامج',
            'rating_equipment_status' => 'حالة التجهيزات والورشات',
            'rating_equipment_suitability' => 'مناسبة التجهيزات للتخصص',
            'rating_safety' => 'الأمن والسلامة',
            'rating_raw_materials' => 'توفر المواد الأولية',
            'rating_duration' => 'مناسبة مدة التكوين',
        ];

        $allRatings = SurveyResponse::pluck('ratings')->filter();
        $criteriaSums = array_fill_keys(array_keys($criteriaKeys), 0);
        $criteriaCounts = array_fill_keys(array_keys($criteriaKeys), 0);

        foreach ($allRatings as $r) {
            if (is_array($r)) {
                foreach ($criteriaKeys as $key => $label) {
                    if (isset($r[$key]) && is_numeric($r[$key])) {
                        $criteriaSums[$key] += (float)$r[$key];
                        $criteriaCounts[$key]++;
                    }
                }
            }
        }

        $criteriaAverages = [];
        $totalRatingSum = 0;
        $totalRatingCount = 0;

        foreach ($criteriaKeys as $key => $label) {
            $avg = ($criteriaCounts[$key] > 0) ? round($criteriaSums[$key] / $criteriaCounts[$key], 2) : 0;
            $criteriaAverages[$key] = [
                'label' => $label,
                'avg' => $avg,
            ];
            $totalRatingSum += $criteriaSums[$key];
            $totalRatingCount += $criteriaCounts[$key];
        }

        $overallAvgRating5 = ($totalRatingCount > 0) ? round($totalRatingSum / $totalRatingCount, 2) : 0;

        // Referral Sources breakdown
        $referralLabels = [
            'family_friends' => 'الأهل والأصدقاء',
            'institution' => 'مؤسسة التكوين',
            'social_media' => 'منصات التواصل',
            'media' => 'وسائل الإعلام',
            'other' => 'طريقة أخرى',
        ];
        $referrals = SurveyResponse::select('referral_source', DB::raw('count(*) as count'))
            ->groupBy('referral_source')
            ->pluck('count', 'referral_source')
            ->toArray();

        $referralBreakdown = [];
        foreach ($referralLabels as $k => $lbl) {
            $cnt = $referrals[$k] ?? 0;
            $pct = $totalResponses > 0 ? round(($cnt / $totalResponses) * 100, 1) : 0;
            $referralBreakdown[] = ['key' => $k, 'label' => $lbl, 'count' => $cnt, 'percent' => $pct];
        }

        // Age groups breakdown
        $ageGroups = SurveyResponse::select('age_group', DB::raw('count(*) as count'))
            ->groupBy('age_group')
            ->pluck('count', 'age_group')
            ->toArray();

        // Wilaya top breakdown
        $wilayaBreakdown = SurveyResponse::with('wilaya:id,name_ar')
            ->select('wilaya_id', DB::raw('count(*) as count'), DB::raw('AVG(overall_score) as avg_score'))
            ->whereNotNull('wilaya_id')
            ->groupBy('wilaya_id')
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'wilaya_name' => $item->wilaya?->name_ar ?? 'غير محدد',
                    'count'       => $item->count,
                    'avg_score'   => round($item->avg_score, 2),
                ];
            });

        // Specialty top breakdown
        $specialiteBreakdown = SurveyResponse::select('specialite_name', DB::raw('count(*) as count'), DB::raw('AVG(overall_score) as avg_score'))
            ->whereNotNull('specialite_name')
            ->groupBy('specialite_name')
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'specialite_name' => $item->specialite_name,
                    'count'           => $item->count,
                    'avg_score'       => round($item->avg_score, 2),
                ];
            });

        // Recent responses list
        $recentResponses = SurveyResponse::with('wilaya:id,name_ar')
            ->orderByDesc('id')
            ->paginate(15);

        return [
            'total_participants'  => $totalResponses,
            'avg_rating_5'        => $overallAvgRating5,
            'avg_score_10'        => round($avgScore10, 2),
            'recommend_percent'   => $recommendPercent,
            'criteria_averages'   => $criteriaAverages,
            'referral_sources'    => $referralBreakdown,
            'age_groups'          => $ageGroups,
            'wilaya_breakdown'    => $wilayaBreakdown,
            'specialite_breakdown'=> $specialiteBreakdown,
            'recent_responses'    => $recentResponses,
        ];
    }
}
