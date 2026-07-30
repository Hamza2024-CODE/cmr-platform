<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('applicant_id')->constrained('applicants')->restrictOnDelete();
            $table->foreignId('registration_campaign_id')->constrained('registration_campaigns')->restrictOnDelete();
            $table->string('tracking_number', 30)->unique();
            $table->unsignedInteger('wilaya_id');
            $table->foreign('wilaya_id')->references('id')->on('wilayas')->restrictOnDelete();
            $table->foreignId('specialite_id')->constrained('specialites')->restrictOnDelete();
            $table->enum('status', [
                'pending',
                'under_review',
                'accepted',
                'rejected',
                'assigned',
                'cancelled'
            ])->default('pending')->index();
            $table->char('verification_token_hash', 64)->nullable()->unique();
            $table->timestamps();

            // Composite indexes for fast Campaign & Wilaya Dashboard querying
            $table->index(['registration_campaign_id', 'wilaya_id', 'status'], 'idx_camp_wilaya_status');
            $table->index(['registration_campaign_id', 'specialite_id', 'status'], 'idx_camp_spec_status');
            $table->unique(['applicant_id', 'registration_campaign_id'], 'uq_applicant_campaign');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
