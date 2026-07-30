<?php

namespace App\Http\Controllers;

use App\Enums\OtpPurpose;
use App\Services\OtpService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OtpController extends Controller
{
    public function __construct(
        protected OtpService $otpService
    ) {}

    /**
     * Send OTP code endpoint.
     */
    public function send(Request $request): JsonResponse
    {
        $request->validate([
            'destination' => ['required', 'string'],
            'purpose' => ['required', 'string'],
        ]);

        try {
            $purpose = OtpPurpose::from($request->purpose);
            $code = $this->otpService->generateOtp($request->destination, $purpose);

            // In local/testing mode, return the code in JSON response for instant verification during manual testing
            $responseData = [
                'status' => 'success',
                'message' => __('تم إرسال رمز التحقق بنجاح.'),
            ];

            if (app()->environment('local')) {
                $responseData['debug_code'] = $code;
            }

            return response()->json($responseData);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Verify OTP code endpoint.
     */
    public function verify(Request $request): JsonResponse
    {
        $request->validate([
            'destination' => ['required', 'string'],
            'code' => ['required', 'string', 'size:6'],
            'purpose' => ['required', 'string'],
        ]);

        try {
            $purpose = OtpPurpose::from($request->purpose);
            $isValid = $this->otpService->verifyOtp($request->destination, $request->code, $purpose);

            if (! $isValid) {
                return response()->json([
                    'status' => 'error',
                    'message' => __('رمز التحقق غير صحيح أو منتهي الصلاحية.'),
                ], 422);
            }

            return response()->json([
                'status' => 'success',
                'message' => __('تم التحقق من الرمز بنجاح.'),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
