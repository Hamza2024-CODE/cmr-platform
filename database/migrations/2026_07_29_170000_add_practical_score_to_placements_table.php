<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            // نقطة التربص التطبيقي من 20
            $table->decimal('practical_score', 4, 2)->nullable()->after('notes')
                  ->comment('نقطة التربص التطبيقي / 20');
            // تاريخ تسجيل النقطة
            $table->date('score_recorded_at')->nullable()->after('practical_score');
            // ملاحظات الأستاذ المشرف
            $table->text('supervisor_notes')->nullable()->after('score_recorded_at');
        });
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropColumn(['practical_score', 'score_recorded_at', 'supervisor_notes']);
        });
    }
};
