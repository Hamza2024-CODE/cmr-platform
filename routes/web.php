<?php

use App\Http\Controllers\Admin\ApplicantAdminController;
use App\Http\Controllers\Admin\ApplicationAdminController;
use App\Http\Controllers\Admin\AuditAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DistributionAdminController;
use App\Http\Controllers\Admin\DocumentAdminController;
use App\Http\Controllers\Admin\InstitutionAdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsAdminController;
use App\Http\Controllers\Admin\SpecialiteAdminController;
use App\Http\Controllers\Admin\StatisticsAdminController;
use App\Http\Controllers\Admin\TraineeAdminController;
use App\Http\Controllers\Admin\UserDelegationController;
use App\Http\Controllers\Admin\WorkflowAdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\Admin\SurveyAdminController;
use App\Http\Controllers\Admin\BranchAdminController;
use App\Http\Controllers\Admin\BranchPvAdminController;
use Illuminate\Support\Facades\Route;

// Public National Portal Routes
Route::get('/', [PortalController::class, 'index'])->name('portal.index');
Route::get('/register', [PortalController::class, 'registerForm'])->name('portal.register');
Route::get('/track', [PortalController::class, 'trackForm'])->name('portal.track');
Route::get('/receipt/{tracking_number}', [PortalController::class, 'registrationReceipt'])->name('portal.receipt');
Route::get('/verify/certificate/{tracking_number}', [PortalController::class, 'verifyCertificate'])->name('portal.verify.certificate');

// Public Gamified Evaluation Survey Routes
Route::get('/api/survey/questions', [SurveyController::class, 'getQuestions'])->name('survey.questions');
Route::post('/survey/submit', [SurveyController::class, 'store'])->name('survey.store')->middleware('throttle:10,1');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => view('auth.login'))->name('login');
    Route::post('/login', [LoginController::class, 'loginWeb'])->name('login.web')->middleware('throttle:5,1');
});

// Authenticated Scoped Admin Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logoutWeb'])->name('logout');

    // Central Admin & Scoped Wilaya/DFEP Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Applications & Applicants Scoped Management
    Route::get('/admin/applications', [ApplicationAdminController::class, 'index'])->name('admin.applications.index');
    Route::post('/admin/applications/batch-assign', [ApplicationAdminController::class, 'batchAssign'])->name('admin.applications.batch-assign');
    Route::post('/admin/applications/{application}/assign', [ApplicationAdminController::class, 'assign'])->name('admin.applications.assign');
    Route::put('/admin/applications/{application}', [ApplicationAdminController::class, 'update'])->name('admin.applications.update');
    Route::delete('/admin/applications/{application}', [ApplicationAdminController::class, 'destroy'])->name('admin.applications.destroy');

    Route::get('/admin/applicants', [ApplicantAdminController::class, 'index'])->name('admin.applicants.index');
    Route::post('/admin/applicants', [ApplicantAdminController::class, 'store'])->name('admin.applicants.store');
    Route::put('/admin/applicants/{applicant}', [ApplicantAdminController::class, 'update'])->name('admin.applicants.update');
    Route::delete('/admin/applicants/{applicant}', [ApplicantAdminController::class, 'destroy'])->name('admin.applicants.destroy');

    // Specialties & Institutions Management
    Route::get('/admin/specialites', [SpecialiteAdminController::class, 'index'])->name('admin.specialites.index');
    Route::post('/admin/specialites', [SpecialiteAdminController::class, 'store'])->name('admin.specialites.store');
    Route::put('/admin/specialites/{specialite}', [SpecialiteAdminController::class, 'update'])->name('admin.specialites.update');
    Route::delete('/admin/specialites/{specialite}', [SpecialiteAdminController::class, 'destroy'])->name('admin.specialites.destroy');

    Route::get('/admin/institutions', [InstitutionAdminController::class, 'index'])->name('admin.institutions.index');
    Route::post('/admin/institutions', [InstitutionAdminController::class, 'store'])->name('admin.institutions.store');
    Route::put('/admin/institutions/{institution}', [InstitutionAdminController::class, 'update'])->name('admin.institutions.update');
    Route::delete('/admin/institutions/{institution}', [InstitutionAdminController::class, 'destroy'])->name('admin.institutions.destroy');

    // DFEP Sub-Account Delegation
    Route::get('/admin/users/delegate', [UserDelegationController::class, 'index'])->name('admin.users.delegate');
    Route::post('/admin/users/delegate', [UserDelegationController::class, 'store'])->name('admin.users.delegate.store');

    Route::get('/admin/distribution', [DistributionAdminController::class, 'index'])->name('admin.distribution.index');
    Route::post('/admin/distribution/run', [DistributionAdminController::class, 'run'])->name('admin.distribution.run');
    Route::get('/admin/documents', [DocumentAdminController::class, 'index'])->name('admin.documents.index');
    Route::get('/admin/workflow', [WorkflowAdminController::class, 'index'])->name('admin.workflow.index');

    // Trainees Management (ملفات المتربصين + تعديل الملف + نقطة التربص التطبيقي + شهادة التأهيل)
    Route::get('/admin/trainees', [TraineeAdminController::class, 'index'])->name('admin.trainees.index');
    Route::put('/admin/trainees/{application}', [TraineeAdminController::class, 'updateTrainee'])->name('admin.trainees.update');
    Route::post('/admin/trainees/{application}/score', [TraineeAdminController::class, 'updateScore'])->name('admin.trainees.score');
    Route::get('/admin/trainees/{application}/certificate', [TraineeAdminController::class, 'certificate'])->name('admin.trainees.certificate');

    // Branch Management & Trainee Allocation
    Route::get('/admin/branches', [BranchAdminController::class, 'index'])->name('admin.branches.index');
    Route::post('/admin/branches', [BranchAdminController::class, 'store'])->name('admin.branches.store');
    Route::post('/admin/branches/assign-trainees', [BranchAdminController::class, 'assignTrainees'])->name('admin.branches.assign_trainees');

    // Branch Opening PV Reports (محاضر فتح الفروع والتكوين)
    Route::get('/admin/branch-pv/create/{branch}', [BranchPvAdminController::class, 'create'])->name('admin.branch-pv.create');
    Route::post('/admin/branch-pv', [BranchPvAdminController::class, 'store'])->name('admin.branch-pv.store');
    Route::get('/admin/branch-pv/{publicId}', [BranchPvAdminController::class, 'show'])->name('admin.branch-pv.show');
    Route::get('/admin/branch-pv/{publicId}/print', [BranchPvAdminController::class, 'print'])->name('admin.branch-pv.print');

    // Evaluation Survey Admin Dashboard & Management
    Route::get('/admin/survey', [SurveyAdminController::class, 'index'])->name('admin.survey.index');
    Route::get('/admin/survey/export', [SurveyAdminController::class, 'exportCsv'])->name('admin.survey.export');
    Route::get('/admin/survey/questions', [SurveyAdminController::class, 'questions'])->name('admin.survey.questions');
    Route::put('/admin/survey/questions/{question}', [SurveyAdminController::class, 'updateQuestion'])->name('admin.survey.questions.update');

    // Statistics, Audit Logs & System Settings & User Profile
    Route::get('/admin/statistics', [StatisticsAdminController::class, 'index'])->name('admin.statistics.index');
    Route::get('/admin/audit', [AuditAdminController::class, 'index'])->name('admin.audit.index');
    Route::get('/admin/settings', [SettingsAdminController::class, 'index'])->name('admin.settings.index');
    Route::post('/admin/settings', [SettingsAdminController::class, 'update'])->name('admin.settings.update');
    Route::post('/admin/settings/cert-layout', [SettingsAdminController::class, 'saveCertLayout'])->name('admin.settings.cert_layout');
    Route::get('/admin/profile', [ProfileController::class, 'index'])->name('admin.profile.index');
    Route::put('/admin/profile', [ProfileController::class, 'update'])->name('admin.profile.update');

    // JSON API: Institutions by Wilaya (for dynamic assign modal filtering)
    Route::get('/admin/api/institutions-by-wilaya/{wilaya}', function (\App\Models\Wilaya $wilaya) {
        $institutions = \App\Models\Institution::where('wilaya_id', $wilaya->id)
            ->where('active', true)
            ->select('id', 'code', 'name_ar', 'total_capacity')
            ->get();
        return response()->json($institutions);
    })->name('admin.api.institutions.by.wilaya');

    // JSON API: Get count of unassigned applications for batch orientation
    Route::get('/admin/api/unassigned-applications-count', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\Application::query();
        if ($request->filled('wilaya_id')) {
            $query->where('wilaya_id', $request->wilaya_id);
        }
        if ($request->filled('specialite_id')) {
            $query->where('specialite_id', $request->specialite_id);
        }
        if ($request->boolean('unassigned_only', true)) {
            $query->whereDoesntHave('placement');
        }
        return response()->json(['count' => $query->count()]);
    })->name('admin.api.unassigned.count');

    // JSON API: Get eligible applicants list by wilaya for batch selection (checkbox)
    Route::get('/admin/api/eligible-applicants', function (\Illuminate\Http\Request $request) {
        if (!$request->filled('wilaya_id')) {
            return response()->json([]);
        }
        $query = \App\Models\Application::with(['applicant', 'specialite'])
            ->where('wilaya_id', $request->wilaya_id)
            ->whereDoesntHave('placement');

        if ($request->filled('specialite_id')) {
            $query->where('specialite_id', $request->specialite_id);
        }

        $apps = $query->orderBy('id')->get()->map(function ($app) {
            return [
                'id'              => $app->id,
                'tracking_number' => $app->tracking_number,
                'full_name_ar'    => $app->applicant?->full_name_ar ?? '-',
                'full_name_fr'    => $app->applicant?->full_name_fr ?? '-',
                'date_of_birth'   => $app->applicant?->date_of_birth?->format('d/m/Y') ?? '-',
                'gender'          => $app->applicant?->gender === 'M' ? 'ذكر' : 'أنثى',
                'phone'           => $app->applicant?->phone ?? '-',
                'specialite'      => $app->specialite?->name_ar ?? '-',
            ];
        });
        return response()->json($apps);
    })->name('admin.api.eligible.applicants');

    // JSON API: Get institution IDs linked to a specialite (for edit modal pre-selection)
    Route::get('/admin/api/specialite-institutions/{specialite}', function (\App\Models\Specialite $specialite) {
        $ids = $specialite->institutions()->pluck('institutions.id');
        return response()->json(['institution_ids' => $ids]);
    })->name('admin.api.specialite.institutions');

    // Users Management Routes
    Route::put('/admin/users/{user}', [UserDelegationController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [UserDelegationController::class, 'destroy'])->name('admin.users.destroy');
});
