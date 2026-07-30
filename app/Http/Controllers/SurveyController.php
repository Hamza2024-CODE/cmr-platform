<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSurveyResponseRequest;
use App\Models\SurveyQuestion;
use App\Models\Wilaya;
use App\Models\Specialite;
use App\Services\SurveyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    protected SurveyService $surveyService;

    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }

    /**
     * Store public survey submission.
     */
    public function store(StoreSurveyResponseRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $response = $this->surveyService->processSubmission($validated, $request);

            return response()->json([
                'success'    => true,
                'message'    => 'شكراً لك! تم تسليم مشاركتك وتقييمك بنجاح.',
                'public_id'  => $response->public_id,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء حفظ الإجابات. يرجى المحاولة مرة أخرى.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get survey configuration and questions dynamically for frontend modal.
     */
    public function getQuestions(): JsonResponse
    {
        $questions = SurveyQuestion::where('active', true)
            ->orderBy('step')
            ->orderBy('sort_order')
            ->get();

        $wilayas = Wilaya::select('id', 'code', 'name_ar')->orderBy('id')->get();
        $specialites = Specialite::select('id', 'code', 'name_ar')->orderBy('name_ar')->get();

        return response()->json([
            'questions'   => $questions,
            'wilayas'     => $wilayas,
            'specialites' => $specialites,
        ]);
    }
}
