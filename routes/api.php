<?php

use App\DTOs\ApplicantData;
use App\DTOs\ApplicationRegistrationData;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\OtpController;
use App\Services\ApplicationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public API v1 Endpoints
Route::prefix('v1')->group(function () {

    // Auth & Tokens
    Route::post('/auth/login', [LoginController::class, 'loginApi'])->middleware('throttle:login');

    // OTP Engine
    Route::post('/otp/send', [OtpController::class, 'send'])->middleware('throttle:otp');
    Route::post('/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:otp');

    // Public Specialty Discovery Search API
    Route::get('/specialites/search', [\App\Http\Controllers\PortalController::class, 'searchSpecialites']);

    // Candidate Application Registration (Throttle: 5/min + Idempotent support)
    Route::post('/applications/register', function (Request $request, ApplicationService $applicationService) {
        $request->validate([
            'nin' => ['required', 'string', 'size:18'],
            'nom_ar' => ['required', 'string', 'max:100'],
            'prenom_ar' => ['required', 'string', 'max:100'],
            'nom_fr' => ['required', 'string', 'max:100'],
            'prenom_fr' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:M,F'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:150'],
            'wilaya_id' => ['required', 'integer', 'exists:wilayas,id'],
            'specialite_id' => ['required', 'integer', 'exists:specialites,id'],
        ]);

        // Auto-assign active campaign
        $activeCampaign = \App\Models\RegistrationCampaign::where('status', 'active')->first()
            ?? \App\Models\RegistrationCampaign::firstOrCreate(
                ['code' => 'CAMP-2026-AUTUMN'],
                [
                    'academic_year_id' => \App\Models\AcademicYear::firstOrCreate(
                        ['code' => '2025/2026'],
                        ['start_date' => '2025-09-01', 'end_date' => '2026-06-30', 'is_current' => true]
                    )->id,
                    'name_ar' => 'دورة خريف 2026',
                    'name_fr' => 'Session Automne 2026',
                    'start_date' => '2026-09-01',
                    'end_date' => '2026-10-31',
                    'status' => 'active',
                ]
            );

        $applicantDto = ApplicantData::fromArray($request->all());
        $appDto = ApplicationRegistrationData::fromArray(array_merge($request->all(), [
            'registration_campaign_id' => $activeCampaign->id,
            'institution_id' => \App\Models\Institution::where('wilaya_id', $request->wilaya_id)->first()?->id
                ?? \App\Models\Institution::firstOrCreate(
                    ['code' => 'INSFP-' . sprintf('%02d', $request->wilaya_id) . '-01'],
                    [
                        'wilaya_id' => $request->wilaya_id,
                        'name_ar' => 'المعهد الوطني المتخصص في التكوين المهني - ولاية ' . $request->wilaya_id,
                        'name_fr' => 'INSFP Wilaya ' . $request->wilaya_id,
                        'active' => true,
                    ]
                )->id,
        ]));

        try {
            $application = $applicationService->register($applicantDto, $appDto);

            return response()->json([
                'status' => 'success',
                'message' => __('تم تقديم طلب التسجيل الأولي بنجاح.'),
                'data' => [
                    'tracking_number' => $application->tracking_number,
                    'public_id' => $application->public_id,
                    'status' => $application->status->value,
                    'created_at' => $application->created_at->toIso8601String(),
                ],
            ], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            $errorMsg = __('حدث خطأ أثناء معالجة بيانات المترشح.');
            if (str_contains($e->getMessage(), 'applicants_phone_unique')) {
                $errorMsg = __('رقم الهاتف هذا مستعمل مسبقاً في حساب مترشح آخر.');
            } elseif (str_contains($e->getMessage(), 'applicants_email_unique')) {
                $errorMsg = __('البريد الإلكتروني هذا مستعمل مسبقاً.');
            }
            return response()->json([
                'status' => 'error',
                'message' => $errorMsg,
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    })->middleware(['throttle:registration', 'idempotent'])->name('api.v1.applications.register');

    // Document Uploads
    Route::post('/documents/upload', [DocumentController::class, 'upload'])->middleware('throttle:api');

    // External ERP / GMAO Certificate Extraction API
    Route::get('/certificates/export', [\App\Http\Controllers\Api\CertificateExportApiController::class, 'export'])->name('api.v1.certificates.export');

    // Authenticated Sanctum API Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [LogoutController::class, 'logoutApi']);
        Route::get('/user', fn (Request $request) => $request->user());
        Route::get('/documents/{document}/download', [DocumentController::class, 'download']);
    });
});
