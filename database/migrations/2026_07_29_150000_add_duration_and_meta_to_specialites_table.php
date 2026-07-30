<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('specialites', function (Blueprint $table) {
            $table->string('branch', 150)->nullable()->after('name_fr')->comment('الشعبة المهنية');
            $table->unsignedTinyInteger('level')->default(4)->after('branch')->comment('مستوى التأهيل 1-5');
            $table->unsignedSmallInteger('duration_value')->default(24)->after('level')->comment('قيمة مدة التكوين');
            $table->enum('duration_unit', ['days', 'months'])->default('months')->after('duration_value')->comment('وحدة مدة التكوين: أيام أو أشهر');
        });
    }

    public function down(): void
    {
        Schema::table('specialites', function (Blueprint $table) {
            $table->dropColumn(['branch', 'level', 'duration_value', 'duration_unit']);
        });
    }
};
