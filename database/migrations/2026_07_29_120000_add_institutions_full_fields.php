<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            if (! Schema::hasColumn('institutions', 'institution_type')) {
                $table->string('institution_type', 150)->nullable()->after('name_fr');
            }
            if (! Schema::hasColumn('institutions', 'commune')) {
                $table->string('commune', 150)->nullable()->after('address');
            }
            if (! Schema::hasColumn('institutions', 'fax')) {
                $table->string('fax', 50)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('institutions', 'capacity_theoretical')) {
                $table->integer('capacity_theoretical')->default(0)->after('total_capacity');
            }
            if (! Schema::hasColumn('institutions', 'capacity_real')) {
                $table->integer('capacity_real')->default(0)->after('capacity_theoretical');
            }
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropColumn(['institution_type', 'commune', 'fax', 'capacity_theoretical', 'capacity_real']);
        });
    }
};
