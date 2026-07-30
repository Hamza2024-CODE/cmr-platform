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
        // 1. Branches Table (الأفواج / الفروع التكوينية)
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('specialite_id')->constrained('specialites')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();

            $table->string('code', 50);
            $table->string('name', 100); // e.g. "الفوج 01", "الفوج 02"
            $table->unsignedInteger('capacity')->default(30);
            $table->string('status', 30)->default('active'); // active, archived

            $table->timestamps();

            $table->unique(['institution_id', 'specialite_id', 'code']);
        });

        // 2. Add branch_id to placements
        Schema::table('placements', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('specialite_id')->constrained('branches')->nullOnDelete();
        });

        // 3. Branch Opening PVs Table (محاضر فتح الفروع)
        Schema::create('branch_pvs', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();

            $table->foreignId('branch_id')->constrained('branches')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->foreignId('specialite_id')->constrained('specialites')->cascadeOnDelete();
            
            $table->unsignedInteger('wilaya_id');
            $table->foreign('wilaya_id')->references('id')->on('wilayas')->cascadeOnDelete();

            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();

            // Document User Editable Metadata
            $table->string('pv_number', 50);
            $table->date('pv_date');
            $table->string('qualification_level', 100)->default('الخامس');
            $table->date('training_start_date');
            $table->date('training_end_date');
            $table->string('training_organization_mode')->nullable(); // نمط تنظيم التكوين
            $table->string('management_mode')->nullable();           // نمط التسيير
            $table->string('branch_manager')->nullable();            // المسؤول عن الفرع

            $table->unsignedInteger('foreign_trainees_count')->default(0);
            $table->unsignedInteger('special_needs_count')->default(0);

            // Server-Side Strict Calculated Telemetry
            $table->unsignedInteger('total_trainees')->default(0);
            $table->unsignedInteger('female_trainees')->default(0);

            // Historical Immutable Snapshot JSON
            $table->json('snapshot_data');

            $table->string('status', 30)->default('approved');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            $table->index(['institution_id', 'specialite_id', 'pv_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branch_pvs');

        Schema::table('placements', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropColumn('branch_id');
        });

        Schema::dropIfExists('branches');
    }
};
