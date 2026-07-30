<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Wilaya;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WilayaSeeder extends Seeder
{
    public function run(): void
    {
        // Complete 69 Algerian Wilayas (58 original + 11 new in 2026)
        $wilayas = [
            1  => ['ar' => 'أدرار', 'fr' => 'Adrar', 'parent' => null],
            2  => ['ar' => 'الشلف', 'fr' => 'Chlef', 'parent' => null],
            3  => ['ar' => 'الأغواط', 'fr' => 'Laghouat', 'parent' => null],
            4  => ['ar' => 'أم البواقي', 'fr' => 'Oum El Bouaghi', 'parent' => null],
            5  => ['ar' => 'باتنة', 'fr' => 'Batna', 'parent' => null],
            6  => ['ar' => 'بجاية', 'fr' => 'Béjaïa', 'parent' => null],
            7  => ['ar' => 'بسكرة', 'fr' => 'Biskra', 'parent' => null],
            8  => ['ar' => 'بشار', 'fr' => 'Béchar', 'parent' => null],
            9  => ['ar' => 'البليدة', 'fr' => 'Blida', 'parent' => null],
            10 => ['ar' => 'البويرة', 'fr' => 'Bouira', 'parent' => null],
            11 => ['ar' => 'تمنراست', 'fr' => 'Tamanrasset', 'parent' => null],
            12 => ['ar' => 'تبسة', 'fr' => 'Tébessa', 'parent' => null],
            13 => ['ar' => 'تلمسان', 'fr' => 'Tlemcen', 'parent' => null],
            14 => ['ar' => 'تيارت', 'fr' => 'Tiaret', 'parent' => null],
            15 => ['ar' => 'تيزي وزو', 'fr' => 'Tizi Ouzou', 'parent' => null],
            16 => ['ar' => 'الجزائر', 'fr' => 'Alger', 'parent' => null],
            17 => ['ar' => 'الجلفة', 'fr' => 'Djelfa', 'parent' => null],
            18 => ['ar' => 'جيجل', 'fr' => 'Jijel', 'parent' => null],
            19 => ['ar' => 'سطيف', 'fr' => 'Sétif', 'parent' => null],
            20 => ['ar' => 'سعيدة', 'fr' => 'Saïda', 'parent' => null],
            21 => ['ar' => 'سكيكدة', 'fr' => 'Skikda', 'parent' => null],
            22 => ['ar' => 'سيدي بلعباس', 'fr' => 'Sidi Bel Abbès', 'parent' => null],
            23 => ['ar' => 'عنابة', 'fr' => 'Annaba', 'parent' => null],
            24 => ['ar' => 'قالمة', 'fr' => 'Guelma', 'parent' => null],
            25 => ['ar' => 'قسنطينة', 'fr' => 'Constantine', 'parent' => null],
            26 => ['ar' => 'المدية', 'fr' => 'Médéa', 'parent' => null],
            27 => ['ar' => 'مستغانم', 'fr' => 'Mostaganem', 'parent' => null],
            28 => ['ar' => 'المسيلة', 'fr' => 'M\'Sila', 'parent' => null],
            29 => ['ar' => 'معسكر', 'fr' => 'Mascara', 'parent' => null],
            30 => ['ar' => 'ورقلة', 'fr' => 'Ouargla', 'parent' => null],
            31 => ['ar' => 'وهران', 'fr' => 'Oran', 'parent' => null],
            32 => ['ar' => 'البيض', 'fr' => 'El Bayadh', 'parent' => null],
            33 => ['ar' => 'إليزي', 'fr' => 'Illizi', 'parent' => null],
            34 => ['ar' => 'برج بوعريريج', 'fr' => 'Bordj Bou Arréridj', 'parent' => null],
            35 => ['ar' => 'بومرداس', 'fr' => 'Boumerdès', 'parent' => null],
            36 => ['ar' => 'الطارف', 'fr' => 'El Tarf', 'parent' => null],
            37 => ['ar' => 'تندوف', 'fr' => 'Tindouf', 'parent' => null],
            38 => ['ar' => 'تيسمسيلت', 'fr' => 'Tissemsilt', 'parent' => null],
            39 => ['ar' => 'الوادي', 'fr' => 'El Oued', 'parent' => null],
            40 => ['ar' => 'خنشلة', 'fr' => 'Khenchela', 'parent' => null],
            41 => ['ar' => 'سوق أهراس', 'fr' => 'Souk Ahras', 'parent' => null],
            42 => ['ar' => 'تيبازة', 'fr' => 'Tipaza', 'parent' => null],
            43 => ['ar' => 'ميلة', 'fr' => 'Mila', 'parent' => null],
            44 => ['ar' => 'عين الدفلى', 'fr' => 'Aïn Defla', 'parent' => null],
            45 => ['ar' => 'النعامة', 'fr' => 'Naâma', 'parent' => null],
            46 => ['ar' => 'عين تموشنت', 'fr' => 'Aïn Témouchent', 'parent' => null],
            47 => ['ar' => 'غرداية', 'fr' => 'Ghardaïa', 'parent' => null],
            48 => ['ar' => 'غليزان', 'fr' => 'Relizane', 'parent' => null],
            49 => ['ar' => 'تيميمون', 'fr' => 'Timimoun', 'parent' => null],
            50 => ['ar' => 'برج باجي مختار', 'fr' => 'Bordj Badji Mokhtar', 'parent' => null],
            51 => ['ar' => 'أولاد جلال', 'fr' => 'Ouled Djellal', 'parent' => null],
            52 => ['ar' => 'بني عباس', 'fr' => 'Béni Abbès', 'parent' => null],
            53 => ['ar' => 'إن صالح', 'fr' => 'In Salah', 'parent' => null],
            54 => ['ar' => 'إن قزام', 'fr' => 'In Guezzam', 'parent' => null],
            55 => ['ar' => 'تقرت', 'fr' => 'Touggourt', 'parent' => null],
            56 => ['ar' => 'جانت', 'fr' => 'Djanet', 'parent' => null],
            57 => ['ar' => 'المغير', 'fr' => 'El M\'Ghair', 'parent' => null],
            58 => ['ar' => 'المنيعة', 'fr' => 'El Meniaa', 'parent' => null],

            // 11 New Wilayas Promoted in 2026
            59 => ['ar' => 'آفلو', 'fr' => 'Aflou', 'parent' => 3],
            60 => ['ar' => 'بريكة', 'fr' => 'Barika', 'parent' => 5],
            61 => ['ar' => 'قصر الشلالة', 'fr' => 'Ksar Chellala', 'parent' => 14],
            62 => ['ar' => 'مسعد', 'fr' => 'Messaad', 'parent' => 17],
            63 => ['ar' => 'عين وسارة', 'fr' => 'Aïn Oussera', 'parent' => 17],
            64 => ['ar' => 'بوسعادة', 'fr' => 'Bou Saâda', 'parent' => 28],
            65 => ['ar' => 'الأبيض سيدي الشيخ', 'fr' => 'El Bayadh Sidi Cheikh', 'parent' => 32],
            66 => ['ar' => 'القنطرة', 'fr' => 'El Kantara', 'parent' => 7],
            67 => ['ar' => 'بئر العاتر', 'fr' => 'Bir El Ater', 'parent' => 12],
            68 => ['ar' => 'قصر البخاري', 'fr' => 'Ksar El Boukhari', 'parent' => 26],
            69 => ['ar' => 'العريشة', 'fr' => 'El Aricha', 'parent' => 13],
        ];

        $wilayaRole = Role::where('name', 'wilaya_manager')->first();

        foreach ($wilayas as $id => $data) {
            $code = sprintf('%02d', $id);
            $dirAr = 'مديرية التكوين والتعليم المهنيين لولاية ' . $data['ar'];
            $dirFr = 'DFEP Wilaya de ' . $data['fr'];

            $wilayaModel = Wilaya::updateOrCreate(
                ['id' => $id],
                [
                    'code' => $code,
                    'name_ar' => $data['ar'],
                    'name_fr' => $data['fr'],
                    'parent_wilaya_id' => $data['parent'],
                    'directorate_name_ar' => $dirAr,
                    'directorate_name_fr' => $dirFr,
                    'active' => true,
                    'registration_open' => true,
                ]
            );

            // Auto-create DFEP Directorate Manager Account for each Wilaya
            $dfepUser = User::updateOrCreate(
                ['email' => "dfep.{$code}@san3a.gov.dz"],
                [
                    'public_id' => (string) Str::uuid(),
                    'name' => $dirAr,
                    'password' => Hash::make("San3a@Dfep{$code}2026!"),
                    'wilaya_id' => $id,
                    'institution_id' => null,
                    'active' => true,
                ]
            );

            if ($wilayaRole) {
                $dfepUser->roles()->sync([$wilayaRole->id]);
            }
        }
    }
}
