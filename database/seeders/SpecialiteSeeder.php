<?php

namespace Database\Seeders;

use App\Models\Specialite;
use Illuminate\Database\Seeder;

class SpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        $specialites = [
            ['code' => 'INFO', 'name_ar' => 'الإعلام الآلي', 'name_fr' => 'Informatique', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 500, 'display_order' => 1],
            ['code' => 'ELEC', 'name_ar' => 'الكهرباء الصناعية', 'name_fr' => 'Électricité Industrielle', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 400, 'display_order' => 2],
            ['code' => 'MECA', 'name_ar' => 'الميكانيك', 'name_fr' => 'Mécanique', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 350, 'display_order' => 3],
            ['code' => 'PLOM', 'name_ar' => 'السباكة والتدفئة', 'name_fr' => 'Plomberie et Chauffage', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 300, 'display_order' => 4],
            ['code' => 'COIF', 'name_ar' => 'الحلاقة وتجميل الشعر', 'name_fr' => 'Coiffure', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 250, 'display_order' => 5],
            ['code' => 'COUT', 'name_ar' => 'الخياطة والتفصيل', 'name_fr' => 'Couture et Confection', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 300, 'display_order' => 6],
            ['code' => 'BOUL', 'name_ar' => 'المخابز والحلويات', 'name_fr' => 'Boulangerie-Pâtisserie', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 200, 'display_order' => 7],
            ['code' => 'REST', 'name_ar' => 'فن الطهي والإطعام', 'name_fr' => 'Cuisine-Restauration', 'min_age' => 15, 'max_age' => 25, 'max_seats' => 200, 'display_order' => 8],
            ['code' => 'COMPT', 'name_ar' => 'المحاسبة', 'name_fr' => 'Comptabilité', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 400, 'display_order' => 9],
            ['code' => 'SECR', 'name_ar' => 'السكرتاريا والإدارة', 'name_fr' => 'Secrétariat et Administration', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 350, 'display_order' => 10],
            ['code' => 'MAÇON', 'name_ar' => 'البناء والأشغال العامة', 'name_fr' => 'Maçonnerie-Bâtiment', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 300, 'display_order' => 11],
            ['code' => 'CARROSS', 'name_ar' => 'هياكل السيارات', 'name_fr' => 'Carrosserie Automobile', 'min_age' => 16, 'max_age' => 25, 'max_seats' => 250, 'display_order' => 12],
        ];

        foreach ($specialites as $s) {
            Specialite::updateOrCreate(['code' => $s['code']], array_merge($s, ['active' => true]));
        }
    }
}
