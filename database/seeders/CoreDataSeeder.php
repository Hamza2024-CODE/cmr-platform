<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Institution;
use App\Models\InstitutionSpecialite;
use App\Models\RegistrationCampaign;
use App\Models\Specialite;
use Illuminate\Database\Seeder;

class CoreDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Academic Year
        $year = AcademicYear::firstOrCreate(
            ['code' => '2025/2026'],
            ['start_date' => '2025-09-01', 'end_date' => '2026-06-30', 'is_current' => true]
        );

        // 2. Active Campaign
        $campaign = RegistrationCampaign::firstOrCreate(
            ['code' => 'CAMP-2026-AUTUMN'],
            [
                'academic_year_id' => $year->id,
                'name_ar' => 'دورة خريف 2026 الرئيسية',
                'name_fr' => 'Session Principal Automne 2026',
                'start_date' => '2026-09-01',
                'end_date' => '2026-10-31',
                'status' => 'active',
            ]
        );

        // 3. Specialties
        $specialties = [
            ['code' => 'DEV-WEB', 'name_ar' => 'تطوير المواقع والتطبيقات الرقمية', 'name_fr' => 'Développement Web & Mobile', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 500],
            ['code' => 'NET-SEC', 'name_ar' => 'أمن الشبكات والأنظمة المعلوماتية', 'name_fr' => 'Sécurité Réseaux & Systèmes', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 400],
            ['code' => 'AUTO-IND', 'name_ar' => 'الآلية والصيانة الصناعية', 'name_fr' => 'Automatisme & Maintenance Ind.', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 350],
            ['code' => 'ENRG-REN', 'name_ar' => 'الطاقات المتجددة والكهروتقنية', 'name_fr' => 'Energies Renouvelables', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 300],
        ];

        $specModels = [];
        foreach ($specialties as $idx => $s) {
            $specModels[] = Specialite::firstOrCreate(
                ['code' => $s['code']],
                array_merge($s, ['display_order' => $idx + 1, 'active' => true])
            );
        }

        // 4. Create Institutions across Wilayas with Capacity
        for ($w = 1; $w <= 58; $w++) {
            $inst = Institution::firstOrCreate(
                ['code' => 'INSFP-' . sprintf('%02d', $w) . '-01'],
                [
                    'wilaya_id' => $w,
                    'name_ar' => 'المعهد الوطني المتخصص في التكوين المهني - ولاية ' . $w,
                    'name_fr' => 'INSFP Wilaya ' . sprintf('%02d', $w),
                    'total_capacity' => 500,
                    'active' => true,
                ]
            );

            foreach ($specModels as $sm) {
                InstitutionSpecialite::firstOrCreate(
                    [
                        'institution_id' => $inst->id,
                        'specialite_id' => $sm->id,
                    ],
                    [
                        'total_capacity' => 100,
                        'available_seats' => 100,
                        'active' => true,
                    ]
                );
            }
        }
    }
}
