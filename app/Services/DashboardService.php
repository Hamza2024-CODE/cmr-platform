<?php

namespace App\Services;

use App\Models\Applicant;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\Institution;
use App\Models\InstitutionSpecialite;
use App\Models\RegistrationCampaign;
use App\Models\SecurityEvent;
use App\Models\Specialite;
use App\Models\User;
use App\Models\Wilaya;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Get aggregated central dashboard metrics for SAN3A.
     */
    public function getCentralMetrics(?User $user = null): array
    {
        $cacheKey = 'san3a_admin_dashboard_metrics_' . ($user?->wilaya_id ?? 'global');

        return Cache::remember($cacheKey, 60, function () use ($user) {
            $appQuery = Application::query();
            if ($user && $user->wilaya_id !== null) {
                $appQuery->where('wilaya_id', $user->wilaya_id);
            }

            // 1. Core KPIs
            $totalApplications = (clone $appQuery)->count();
            $pendingCount = (clone $appQuery)->whereIn('status', ['pending', 'submitted'])->count();
            $acceptedCount = (clone $appQuery)->whereIn('status', ['accepted', 'assigned'])->count();
            $rejectedCount = (clone $appQuery)->where('status', 'rejected')->count();

            // 2. Capacity & Institutions Metrics (مصفاة حسـب نطاق حساب المستخدم)
            $seatQuery = InstitutionSpecialite::query();
            $instQuery = Institution::query();
            $applicantQuery = Applicant::query();

            if ($user && $user->wilaya_id !== null) {
                $seatQuery->whereHas('institution', fn($q) => $q->where('wilaya_id', $user->wilaya_id));
                $instQuery->where('wilaya_id', $user->wilaya_id);
                $applicantQuery->whereHas('applications', fn($q) => $q->where('wilaya_id', $user->wilaya_id));
            }

            $totalSeats = (int) (clone $seatQuery)->sum('total_capacity');
            $availableSeats = (int) (clone $seatQuery)->sum('available_seats');
            $totalInstitutions = (clone $instQuery)->count();
            $totalApplicants = (clone $applicantQuery)->count();
            $totalWilayas = Wilaya::where('active', true)->count();
            $totalSpecialites = Specialite::where('active', true)->count();

            // 3. Gender Distribution Statistics (ذكور وإناث مصفاة حسـب نطاق الحساب)
            $maleCount = (int) (clone $applicantQuery)->where('gender', 'M')->count();
            $femaleCount = (int) (clone $applicantQuery)->where('gender', 'F')->count();
            $totalGender = max(1, $maleCount + $femaleCount);
            $genderStats = [
                'male'           => $maleCount,
                'female'         => $femaleCount,
                'male_percent'   => round(($maleCount / $totalGender) * 100, 1),
                'female_percent' => round(($femaleCount / $totalGender) * 100, 1),
            ];

            // 4. Age Distribution Breakdown (الفئات العمرية المصفاة حسـب نطاق الحساب)
            $rawAge = (clone $applicantQuery)->selectRaw("
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 15 AND 16 THEN '15-16'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 17 AND 19 THEN '17-19'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 20 AND 22 THEN '20-22'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 23 AND 26 THEN '23-26'
                    ELSE '27+'
                END as age_group, COUNT(*) as aggregate
            ")->groupBy('age_group')->pluck('aggregate', 'age_group')->toArray();

            $ageStats = [
                '15_16'   => (int) ($rawAge['15-16'] ?? 0),
                '17_19'   => (int) ($rawAge['17-19'] ?? 0),
                '20_22'   => (int) ($rawAge['20-22'] ?? 0),
                '23_26'   => (int) ($rawAge['23-26'] ?? 0),
                '27_plus' => (int) ($rawAge['27+'] ?? 0),
            ];

            // 5. Status Breakdown & Orientation Rate (القبول والتوجيه الفعلي)
            $orientationRate = $totalApplications > 0 ? round(($acceptedCount / $totalApplications) * 100, 1) : 0;

            $statusBreakdown = [
                'accepted'         => $acceptedCount,
                'pending'          => $pendingCount,
                'rejected'         => $rejectedCount,
                'orientation_rate' => $orientationRate,
            ];

            // 6. Top Requested Specialties & Orientation Breakdown (مصفاة 100% حسـب نطاق المستخدم)
            $topSpecialites = Specialite::where('active', true)
                ->withCount([
                    'applications' => function ($q) use ($user) {
                        if ($user && $user->wilaya_id !== null) {
                            $q->where('wilaya_id', $user->wilaya_id);
                        }
                    },
                    'applications as assigned_applications_count' => function ($q) use ($user) {
                        $q->whereIn('status', ['accepted', 'assigned']);
                        if ($user && $user->wilaya_id !== null) {
                            $q->where('wilaya_id', $user->wilaya_id);
                        }
                    },
                    'applications as unassigned_applications_count' => function ($q) use ($user) {
                        $q->whereIn('status', ['pending', 'submitted']);
                        if ($user && $user->wilaya_id !== null) {
                            $q->where('wilaya_id', $user->wilaya_id);
                        }
                    }
                ])
                ->orderByDesc('applications_count')
                ->take(8)
                ->get();

            // 7. Recent Applications
            $recentApplications = (clone $appQuery)
                ->with(['applicant', 'wilaya', 'specialite'])
                ->latest('id')
                ->take(8)
                ->get();

            // 8. Wilaya Statistics Breakdown
            $wilayaStats = Wilaya::where('active', true)
                ->withCount('applications')
                ->orderByDesc('applications_count')
                ->take(10)
                ->get();

            // 9. Security & Audit Logs
            $recentAudits = AuditLog::latest('id')->take(6)->get();
            $securityAlerts = SecurityEvent::latest('id')->take(5)->get();

            // 10. Active Campaign
            $activeCampaign = RegistrationCampaign::where('status', 'active')->first();

            // 11. Real Monthly Trend from Database (مصفى حسـب نطاق الحساب)
            $monthlyData = (clone $appQuery)->selectRaw("DATE_FORMAT(created_at, '%m') as month_num, COUNT(*) as total")
                ->whereNotNull('created_at')
                ->groupBy('month_num')
                ->orderBy('month_num', 'asc')
                ->pluck('total', 'month_num')
                ->toArray();

            $monthNames = [
                '01' => 'جانفي', '02' => 'فيفري', '03' => 'مارس', '04' => 'أفريل',
                '05' => 'ماي', '06' => 'جوان', '07' => 'جويلية', '08' => 'أوت',
                '09' => 'سبتمبر', '10' => 'أكتوبر', '11' => 'نوفمبر', '12' => 'ديسمبر'
            ];

            $labels = [];
            $data = [];
            foreach ($monthlyData as $mKey => $val) {
                $labels[] = $monthNames[$mKey] ?? $mKey;
                $data[] = (int) $val;
            }
            if (empty($labels)) {
                $labels = ['الدورة الحالية 2026'];
                $data = [$totalApplications];
            }
            $monthlyTrend = compact('labels', 'data');

            $occupancyRate = $totalSeats > 0 ? round((($totalSeats - $availableSeats) / $totalSeats) * 100, 1) : 0;

            return compact(
                'totalApplications',
                'pendingCount',
                'acceptedCount',
                'rejectedCount',
                'totalSeats',
                'availableSeats',
                'totalInstitutions',
                'totalApplicants',
                'totalWilayas',
                'totalSpecialites',
                'topSpecialites',
                'recentApplications',
                'wilayaStats',
                'recentAudits',
                'securityAlerts',
                'activeCampaign',
                'monthlyTrend',
                'genderStats',
                'ageStats',
                'statusBreakdown',
                'occupancyRate'
            );
        });
    }
}
