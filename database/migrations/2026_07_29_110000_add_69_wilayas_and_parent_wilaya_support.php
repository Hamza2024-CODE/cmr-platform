<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayas', function (Blueprint $table) {
            $table->unsignedInteger('parent_wilaya_id')->nullable()->after('name_fr');
            $table->string('directorate_name_ar', 255)->nullable()->after('parent_wilaya_id');
            $table->string('directorate_name_fr', 255)->nullable()->after('directorate_name_ar');

            $table->foreign('parent_wilaya_id')->references('id')->on('wilayas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('wilayas', function (Blueprint $table) {
            $table->dropForeign(['parent_wilaya_id']);
            $table->dropColumn(['parent_wilaya_id', 'directorate_name_ar', 'directorate_name_fr']);
        });
    }
};
