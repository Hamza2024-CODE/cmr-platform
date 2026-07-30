<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Services\SurveyService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SurveyAdminController extends Controller
{
    protected SurveyService $surveyService;

    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }

    /**
     * Display Survey Analytics Dashboard & Responses Table.
     */
    public function index(Request $request): View
    {
        $analytics = $this->surveyService->getAnalyticsData();

        return view('admin.survey.index', compact('analytics'));
    }

    /**
     * Display Survey Question Management Page.
     */
    public function questions(): View
    {
        $questions = SurveyQuestion::orderBy('step')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('step');

        return view('admin.survey.questions', compact('questions'));
    }

    /**
     * Update Survey Question Title, Active state, and Options.
     */
    public function updateQuestion(Request $request, SurveyQuestion $question): RedirectResponse
    {
        $validated = $request->validate([
            'title_ar'    => 'required|string|max:255',
            'active'      => 'nullable|boolean',
            'is_required' => 'nullable|boolean',
            'options_raw' => 'nullable|string',
        ]);

        $options = $question->options;
        if ($request->filled('options_raw')) {
            $decoded = json_decode($request->input('options_raw'), true);
            if (is_array($decoded)) {
                $options = $decoded;
            }
        }

        $question->update([
            'title_ar'    => strip_tags(trim($validated['title_ar'])),
            'active'      => $request->has('active'),
            'is_required' => $request->has('is_required'),
            'options'     => $options,
        ]);

        return redirect()->route('admin.survey.questions')->with('success', 'تم تحديث السؤال بنجاح.');
    }

    /**
     * Export all survey responses as UTF-8 CSV with BOM for Excel.
     */
    public function exportCsv(): StreamedResponse
    {
        $responses = SurveyResponse::with('wilaya')->orderByDesc('id')->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename=SAN3A_Survey_Responses_' . date('Y-m-d_H-i') . '.csv',
        ];

        $callback = function () use ($responses) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'ID',
                'رقم UUID',
                'الجنس',
                'الولاية',
                'التخصص',
                'الفئة العمرية',
                'الوضعية الحالية',
                'المستوى الدراسي',
                'مصدر المعرفة',
                'التقييم الإجمالي (/10)',
                'التوصية بالبرنامج',
                'الفترة المقترحة',
                'زمن الاستكمال (ثواني)',
                'تاريخ الإرسال',
            ]);

            foreach ($responses as $r) {
                fputcsv($file, [
                    $r->id,
                    $r->public_id,
                    $r->gender === 'M' ? 'ذكر' : 'أنثى',
                    $r->wilaya?->name_ar ?? '-',
                    $r->specialite_name,
                    $r->age_group,
                    $r->current_status,
                    $r->education_level,
                    $r->referral_source,
                    $r->overall_score,
                    $r->recommend === 'yes' ? 'نعم' : ($r->recommend === 'maybe' ? 'ربما' : 'لا'),
                    $r->suggested_period ?? '-',
                    $r->completion_time_seconds,
                    $r->submitted_at?->format('Y-m-d H:i') ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
