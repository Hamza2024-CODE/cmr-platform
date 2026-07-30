<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class CertificateExportApiController extends Controller
{
    /**
     * API Endpoint for external ERP / GMAO management platforms to extract candidate certificates.
     */
    public function export(Request $request)
    {
        $apiKey = $request->header('X-SAN3A-API-KEY') ?? $request->query('api_key');
        $validKey = SystemSetting::get('erp_api_key', 'SAN3A-GMAO-ERP-SECURE-KEY-2026');

        if ($apiKey !== $validKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'رمز الوصول غير صالح (Invalid API Key for ERP integration)',
            ], 401);
        }

        $query = Application::with(['applicant', 'wilaya', 'specialite', 'institution'])
            ->whereIn('status', ['accepted', 'assigned']);

        if ($request->filled('wilaya_id')) {
            $query->where('wilaya_id', $request->wilaya_id);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        $records = $query->latest('id')->paginate(50);

        $data = $records->map(function ($app) {
            return [
                'tracking_number' => $app->tracking_number,
                'nin' => $app->applicant->nin,
                'candidate_name_ar' => $app->applicant->full_name_ar,
                'candidate_name_fr' => $app->applicant->full_name_fr,
                'date_of_birth' => $app->applicant->date_of_birth,
                'wilaya_code' => sprintf('%02d', $app->wilaya_id),
                'wilaya_name' => $app->wilaya->name_ar,
                'institution_code' => $app->institution?->code,
                'institution_name' => $app->institution?->name_ar,
                'specialite_code' => $app->specialite->code,
                'specialite_name' => $app->specialite->name_ar,
                'status' => $app->status->value,
                'registration_date' => $app->created_at->toIso8601String(),
                'certificate_verification_hash' => hash('sha256', $app->tracking_number . $app->applicant->nin . 'SAN3A_SECRET_VERIFY'),
            ];
        });

        return response()->json([
            'status' => 'success',
            'system' => 'SAN3A Digital Vocational Training Platform 2026',
            'total_certificates' => $records->total(),
            'current_page' => $records->currentPage(),
            'per_page' => $records->perPage(),
            'data' => $data,
        ]);
    }
}
