<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            if (!Schema::hasColumn('placements', 'joining_at')) {
                $table->timestamp('joining_at')->nullable()->after('assigned_at');
            }
            if (!Schema::hasColumn('placements', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
        });

        // Ensure distribution_run_id is nullable for manual/batch admin assignments
        try {
            Schema::table('placements', function (Blueprint $table) {
                $table->unsignedBigInteger('distribution_run_id')->nullable()->change();
            });
        } catch (\Throwable $e) {
            // Ignored if Doctrine DBAL is not installed or already nullable
        }
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            if (Schema::hasColumn('placements', 'joining_at')) {
                $table->dropColumn('joining_at');
            }
            if (Schema::hasColumn('placements', 'notes')) {
                $table->dropColumn('notes');
            }
        });
    }
};
