<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_stages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name_ar', 100);
            $table->string('name_fr', 100);
            $table->unsignedTinyInteger('stage_order')->default(0)->index();
            $table->string('required_role', 50)->nullable();
            $table->boolean('auto_transition')->default(false);
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('application_workflows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('applications')->restrictOnDelete();
            $table->foreignId('current_stage_id')->constrained('workflow_stages')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('workflow_transitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->restrictOnDelete();
            $table->foreignId('from_stage_id')->nullable()->constrained('workflow_stages')->restrictOnDelete();
            $table->foreignId('to_stage_id')->constrained('workflow_stages')->restrictOnDelete();
            $table->unsignedBigInteger('actor_id')->nullable()->index();
            $table->boolean('is_override')->default(false);
            $table->text('override_reason')->nullable();
            $table->timestamps();

            $table->index(['application_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_transitions');
        Schema::dropIfExists('application_workflows');
        Schema::dropIfExists('workflow_stages');
    }
};
