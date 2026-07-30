<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE institution_specialites ADD CONSTRAINT chk_seats_capacity CHECK (available_seats <= total_capacity)');
            DB::statement('ALTER TABLE academic_years ADD CONSTRAINT chk_academic_dates CHECK (end_date > start_date)');
            DB::statement('ALTER TABLE registration_campaigns ADD CONSTRAINT chk_campaign_dates CHECK (end_date > start_date)');
            DB::statement('ALTER TABLE applicants ADD CONSTRAINT chk_nin_last4_len CHECK (CHAR_LENGTH(nin_last4) = 4)');
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE institution_specialites DROP CONSTRAINT chk_seats_capacity');
            DB::statement('ALTER TABLE academic_years DROP CONSTRAINT chk_academic_dates');
            DB::statement('ALTER TABLE registration_campaigns DROP CONSTRAINT chk_campaign_dates');
            DB::statement('ALTER TABLE applicants DROP CONSTRAINT chk_nin_last4_len');
        }
    }
};
