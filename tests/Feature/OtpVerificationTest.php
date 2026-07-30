<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_and_verify_otp_flow(): void
    {
        $phone = '0661998877';

        // 1. Send OTP
        $sendResponse = $this->postJson('/api/v1/otp/send', [
            'destination' => $phone,
            'purpose' => 'phone_verification',
        ]);

        $sendResponse->assertStatus(200);

        // 2. Verify with correct local code
        $verifyResponse = $this->postJson('/api/v1/otp/verify', [
            'destination' => $phone,
            'code' => '123456',
            'purpose' => 'phone_verification',
        ]);

        $verifyResponse->assertStatus(200)
            ->assertJson(['status' => 'success']);
    }
}
