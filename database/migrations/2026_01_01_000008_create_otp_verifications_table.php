<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('otp_verifications', function (Blueprint $table) {
            $table->id();
            $table->char('destination_hash', 64)->index();
            $table->string('code_hash', 255)->comment('Bcrypt / Argon2 hashed OTP code');
            $table->enum('purpose', [
                'registration',
                'login',
                'phone_verification',
                'email_verification',
                'password_reset'
            ])->index();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedTinyInteger('max_attempts')->default(5);
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('consumed_at')->nullable();
            $table->string('request_ip', 45);
            $table->char('user_agent_hash', 64);
            $table->timestamps();

            $table->index(['destination_hash', 'purpose', 'expires_at'], 'idx_otp_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_verifications');
    }
};
