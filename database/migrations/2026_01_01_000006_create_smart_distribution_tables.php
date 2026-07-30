<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribution_rules', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->unsignedSmallInteger('weight')->default(100);
            $table->unsignedTinyInteger('priority')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('distribution_runs', function (Blueprint $table) {
            $table->id();
            $table->string('run_number', 50)->unique();
            $table->foreignId('registration_campaign_id')->constrained('registration_campaigns')->restrictOnDelete();
            $table->string('algorithm_version', 20)->default('1.0.0');
            $table->string('ruleset_version', 20)->default('2026.07');
            $table->char('input_snapshot_hash', 64);
            $table->json('configuration_snapshot');
            $table->enum('status', ['draft', 'running', 'completed', 'rolled_back', 'failed'])->default('draft')->index();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('placement_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_run_id')->constrained('distribution_runs')->restrictOnDelete();
            $table->foreignId('application_id')->constrained('applications')->restrictOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->restrictOnDelete();
            $table->decimal('score', 8, 2)->default(0.00);
            $table->unsignedInteger('rank')->default(0);
            $table->json('score_breakdown_json')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('evaluated_at')->useCurrent();

            $table->index(['distribution_run_id', 'application_id', 'rank'], 'idx_run_app_rank');
        });

        Schema::create('placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribution_run_id')->constrained('distribution_runs')->restrictOnDelete();
            $table->foreignId('application_id')->unique()->constrained('applications')->restrictOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->restrictOnDelete();
            $table->foreignId('specialite_id')->constrained('specialites')->restrictOnDelete();
            $table->timestamp('assigned_at')->useCurrent();
            $table->enum('status', ['provisional', 'confirmed', 'cancelled'])->default('provisional')->index();
            $table->timestamps();

            $table->index(['distribution_run_id', 'institution_id', 'status'], 'idx_run_inst_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('placements');
        Schema::dropIfExists('placement_candidates');
        Schema::dropIfExists('distribution_runs');
        Schema::dropIfExists('distribution_rules');
    }
};
