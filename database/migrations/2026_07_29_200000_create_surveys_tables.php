<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('survey_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('step')->default(1);
            $table->string('question_key')->unique();
            $table->string('title_ar');
            $table->string('type')->default('choice'); // choice, rating_5, rating_10, text
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->string('campaign_id')->default('san3a-2026');
            
            // Step 1: General Info
            $table->string('gender')->nullable();
            $table->unsignedInteger('wilaya_id')->nullable();
            $table->foreign('wilaya_id')->references('id')->on('wilayas')->nullOnDelete();
            $table->string('specialite_name')->nullable();
            $table->string('age_group')->nullable();
            $table->string('current_status')->nullable();
            $table->string('education_level')->nullable();

            // Step 2: Referral Source
            $table->string('referral_source')->nullable();

            // Step 3 & 4: Ratings and Impact
            $table->json('ratings')->nullable();
            $table->json('impact_answers')->nullable();

            // Step 5: Overall Rating & Suggestions
            $table->unsignedTinyInteger('overall_score')->nullable(); // 0 to 10
            $table->string('recommend')->nullable(); // yes, maybe, no
            $table->string('suggested_period')->nullable();
            $table->text('positive_notes')->nullable();
            $table->text('improvement_notes')->nullable();
            $table->text('difficulties_notes')->nullable();

            // Security & Telemetry Metadata
            $table->unsignedInteger('completion_time_seconds')->default(0);
            $table->string('user_agent_hash')->nullable();
            $table->string('ip_hash')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();

            $table->index(['campaign_id', 'submitted_at']);
            $table->index('ip_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_questions');
    }
};
