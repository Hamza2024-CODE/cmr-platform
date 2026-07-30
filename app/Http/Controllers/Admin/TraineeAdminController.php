<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Wilaya;
use App\Models\Specialite;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TraineeAdminController extends Controller
{
    /**
     * عرض قائمة المتربصين المقبولين والموجَّهين مع نقاطهم
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // قاعدة الاستعلام المصفاة حسـب نطاق حساب المستخدم
        $baseQuery = Application::whereIn('status', ['accepted', 'assigned', 'oriented', 'ACCEPTED', 'ASSIGNED', 'ORIENTED']);
        if ($user && $user->wilaya_id !== null) {
            $baseQuery->where('wilaya_id', $user->wilaya_id);
        }

        $query = (clone $baseQuery)->with([
            'applicant',
            'wilaya',
            'specialite',
            'placement.institution',
        ]);

        // فلتر بالولاية (للمسؤول الرئيسي فقط أو لتحديد ولاية ضمن نطاق الحساب)
        if ($request->filled('wilaya_id')) {
            $query->where('wilaya_id', $request->wilaya_id);
        }

        // فلتر بالتخصص
        if ($request->filled('specialite_id')) {
            $query->where('specialite_id', $request->specialite_id);
        }

        // فلتر بالمؤسسة
        if ($request->filled('institution_id')) {
            $query->whereHas('placement', fn($q) =>
                $q->where('institution_id', $request->institution_id)
            );
        }

        // فلتر بحالة النقطة
        if ($request->filled('score_status')) {
            if ($request->score_status === 'scored') {
                $query->whereHas('placement', fn($q) => $q->whereNotNull('practical_score'));
            } elseif ($request->score_status === 'unscored') {
                $query->where(function ($q) {
                    $q->whereDoesntHave('placement')
                      ->orWhereHas('placement', fn($q2) => $q2->whereNull('practical_score'));
                });
            }
        }

        // بحث نصي
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('tracking_number', 'like', "%{$s}%")
                  ->orWhereHas('applicant', fn($q2) =>
                        $q2->where('nom_ar', 'like', "%{$s}%")
                           ->orWhere('prenom_ar', 'like', "%{$s}%")
                           ->orWhere('nom_fr', 'like', "%{$s}%")
                  );
            });
        }

        $trainees     = $query->latest('id')->paginate(20)->withQueryString();
        $wilayas      = $user->wilaya_id !== null ? Wilaya::where('id', $user->wilaya_id)->get() : Wilaya::orderBy('id')->get();
        $specialites  = Specialite::where('active', true)->get();
        $instQuery    = Institution::where('active', true);
        if ($user->wilaya_id !== null) {
            $instQuery->where('wilaya_id', $user->wilaya_id);
        }
        $institutions = $instQuery->get();

        // إحصائيات سريعة مصفاة 100% حسب نطاق حساب المستخدم الحالي
        $totalCount  = (clone $baseQuery)->count();
        $scoredCount = (clone $baseQuery)->whereHas('placement', fn($q) => $q->whereNotNull('practical_score'))->count();
        
        $avgScoreQuery = \App\Models\Placement::whereNotNull('practical_score');
        if ($user && $user->wilaya_id !== null) {
            $avgScoreQuery->whereHas('application', fn($q) => $q->where('wilaya_id', $user->wilaya_id));
        }
        $avgScore = $avgScoreQuery->avg('practical_score');

        $stats = [
            'total'   => $totalCount,
            'scored'  => $scoredCount,
            'pending' => $totalCount - $scoredCount,
            'avg'     => $avgScore ? round($avgScore, 2) : null,
        ];

        return view('admin.trainees.index', compact('trainees', 'wilayas', 'specialites', 'institutions', 'stats'));
    }

    /**
     * تسجيل / تحديث نقطة التربص التطبيقي
     */
    public function updateScore(Request $request, Application $application)
    {
        $request->validate([
            'practical_score'   => 'required|numeric|min:0|max:20',
            'supervisor_notes'  => 'nullable|string|max:500',
            'score_recorded_at' => 'nullable|date',
        ]);

        $placement = $application->placement()->firstOrCreate(
            ['application_id' => $application->id],
            [
                'specialite_id' => $application->specialite_id,
                'assigned_at'   => now(),
                'joining_at'    => now(),
            ]
        );

        $placement->update([
            'practical_score'   => $request->practical_score,
            'supervisor_notes'  => $request->supervisor_notes,
            'score_recorded_at' => $request->score_recorded_at ?? now()->toDateString(),
        ]);

        $name = $application->applicant?->full_name_ar ?? $application->tracking_number;
        return redirect()->back()->with('success', "✅ تم تسجيل نقطة التربص التطبيقي للمتربص {$name}: {$request->practical_score}/20");
    }

    /**
     * عرض وطباعة شهادة التأهيل المهني الأولي
     */
    public function certificate(Request $request, Application $application)
    {
        $application->load(['applicant', 'wilaya', 'specialite', 'placement.institution']);

        $pvNumber   = $request->get('pv_number', '1');
        $pvDate     = $request->get('pv_date', now()->format('Y/m/d'));
        $issueDate  = $request->get('issue_date', now()->format('Y/m/d'));
        $startDate  = $request->get('start_date', '2025/10/05');
        $endDate    = $request->get('end_date', '2026/01/04');
        $specDuration = $application->specialite?->duration_label;
        $duration   = $request->get('duration', $specDuration ?? '3 أشهر');
        $showTitle  = $request->get('show_title', '1');
        $certBgUrl  = \App\Models\SystemSetting::get('cert_bg_url', '/images/cert_bg.jpeg');
        $certLayoutOffsets = json_decode(\App\Models\SystemSetting::get('cert_layout_offsets', '{}'), true) ?: [];

        return view('admin.trainees.certificate', compact(
            'application',
            'pvNumber',
            'pvDate',
            'issueDate',
            'startDate',
            'endDate',
            'duration',
            'showTitle',
            'certBgUrl',
            'certLayoutOffsets'
        ));
    }

    /**
     * تحديث الملف الكامل للمتربص (بيانات شخصية + التخصص والولاية والمؤسسة)
     */
    public function updateTrainee(Request $request, Application $application)
    {
        $applicant = $application->applicant;

        $request->validate([
            'nom_ar'        => 'required|string|max:100',
            'prenom_ar'     => 'required|string|max:100',
            'nom_fr'        => 'required|string|max:100',
            'prenom_fr'     => 'required|string|max:100',
            'nin'           => 'required|string|size:18',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:M,F',
            'phone'         => 'required|string|max:30',
            'email'         => 'required|email|max:150',
            'wilaya_id'     => 'required|exists:wilayas,id',
            'specialite_id' => 'required|exists:specialites,id',
            'institution_id' => 'nullable|exists:institutions,id',
        ]);

        if ($applicant) {
            $ninHmac = \App\Support\NinNormalizer::computeHmac($request->nin);
            $applicant->update([
                'nom_ar'        => $request->nom_ar,
                'prenom_ar'     => $request->prenom_ar,
                'nom_fr'        => $request->nom_fr,
                'prenom_fr'     => $request->prenom_fr,
                'nin_encrypted' => $request->nin,
                'nin_hmac'      => $ninHmac,
                'nin_last4'     => substr($request->nin, -4),
                'date_of_birth' => $request->date_of_birth,
                'gender'        => $request->gender,
                'phone'         => $request->phone,
                'email'         => $request->email,
            ]);
        }

        $application->update([
            'wilaya_id'     => $request->wilaya_id,
            'specialite_id' => $request->specialite_id,
        ]);

        if ($request->filled('institution_id')) {
            $application->placement()->updateOrCreate(
                ['application_id' => $application->id],
                [
                    'institution_id' => $request->institution_id,
                    'specialite_id'  => $request->specialite_id,
                    'assigned_at'    => now(),
                ]
            );
        }

        $name = $applicant?->full_name_ar ?? $application->tracking_number;
        return redirect()->back()->with('success', "✅ تم تحديث ملف المتربص ({$name}) بنجاح.");
    }
}
