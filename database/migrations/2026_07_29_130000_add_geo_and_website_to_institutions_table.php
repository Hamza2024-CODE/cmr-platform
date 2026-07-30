<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            if (! Schema::hasColumn('institutions', 'website')) {
                $table->string('website', 255)->nullable()->after('email');
            }
            if (! Schema::hasColumn('institutions', 'lat')) {
                $table->decimal('lat', 10, 8)->nullable()->after('website');
            }
            if (! Schema::hasColumn('institutions', 'lng')) {
                $table->decimal('lng', 11, 8)->nullable()->after('lat');
            }
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropColumn(['website', 'lat', 'lng']);
        });
    }
};
