<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\RegistrationCampaign;
use App\Models\Wilaya;
use App\Services\SpecialiteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function __construct(
        protected SpecialiteService $specialiteService
    ) {}

    /**
     * Apple/macOS Discovery Homepage.
     */
    public function index()
    {
        $activeCampaign = RegistrationCampaign::where('status', 'active')->first();
        $wilayas = Wilaya::where('active', true)->orderBy('id')->get();
        $specialites = $this->specialiteService->getAvailableSpecialites();
        $stats = $this->specialiteService->getNationalStats();

        return view('portal.index', compact('activeCampaign', 'wilayas', 'specialites', 'stats'));
    }

    /**
     * Live Specialty Search API for Discovery UI.
     */
    public function searchSpecialites(Request $request): JsonResponse
    {
        $search = $request->query('q');
        $level = $request->query('level');

        $specialites = $this->specialiteService->getAvailableSpecialites($search, $level);

        return response()->json([
            'status' => 'success',
            'count' => $specialites->count(),
            'data' => $specialites,
        ]);
    }

    /**
     * 5-Step Wizard Registration Page.
     */
    public function registerForm()
    {
        $activeCampaign = RegistrationCampaign::where('status', 'active')->first();
        $wilayas = Wilaya::where('active', true)->where('registration_open', true)->orderBy('id')->get();
        $specialites = $this->specialiteService->getAvailableSpecialites();
        $enableOtp = \App\Models\SystemSetting::get('enable_otp_verification', '1') === '1';

        return view('portal.register', compact('activeCampaign', 'wilayas', 'specialites', 'enableOtp'));
    }

    /**
     * Application Tracking Form & Status View.
     */
    public function trackForm(Request $request)
    {
        $application = null;
        $trackingNumber = $request->query('tracking_number');

        if ($trackingNumber) {
            $application = Application::where('tracking_number', trim($trackingNumber))
                ->with(['applicant', 'wilaya', 'specialite', 'placement.institution', 'workflow.currentStage'])
                ->first();
        }

        return view('portal.track', compact('application', 'trackingNumber'));
    }

    /**
     * التحقق الرقمي العام من صحة وموثوقية شهادة التأهيل المهني الأولي (Public Certificate Verification)
     */
    public function verifyCertificate(string $trackingNumber)
    {
        $application = Application::where('tracking_number', trim($trackingNumber))
            ->orWhere('public_id', trim($trackingNumber))
            ->with(['applicant', 'wilaya', 'specialite', 'placement.institution'])
            ->first();

        if (!$application) {
            return view('portal.verify-certificate', [
                'isValid' => false,
                'application' => null,
                'trackingNumber' => $trackingNumber,
            ]);
        }

        return view('portal.verify-certificate', [
            'isValid' => true,
            'application' => $application,
            'trackingNumber' => $trackingNumber,
        ]);
    }

    /**
     * عرض وطباعة وصل التسجيل الأولي الرسمي للمترشح (Official Registration Receipt)
     */
    public function registrationReceipt(string $trackingNumber)
    {
        $application = Application::where('tracking_number', trim($trackingNumber))
            ->with(['applicant', 'wilaya', 'specialite', 'placement.institution'])
            ->firstOrFail();

        return view('portal.receipt', compact('application'));
    }
}
