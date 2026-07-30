<?php

namespace Database\Seeders;

use App\Models\WorkflowStage;
use Illuminate\Database\Seeder;

class WorkflowStageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            [
                'code' => 'submitted',
                'name_ar' => 'تم تقديم الطلب',
                'name_fr' => 'Candidature Soumise',
                'stage_order' => 1,
                'required_role' => null,
                'auto_transition' => false,
            ],
            [
                'code' => 'under_review',
                'name_ar' => 'قيد دراسة الملف',
                'name_fr' => 'En Cours d\'Examen',
                'stage_order' => 2,
                'required_role' => 'registration_officer',
                'auto_transition' => false,
            ],
            [
                'code' => 'document_verified',
                'name_ar' => 'تم المصادقة على الوثائق',
                'name_fr' => 'Documents Vérifiés',
                'stage_order' => 3,
                'required_role' => 'registration_officer',
                'auto_transition' => false,
            ],
            [
                'code' => 'orientation_test',
                'name_ar' => 'اختبار التوجيه والتقييم',
                'name_fr' => 'Test d\'Orientation',
                'stage_order' => 4,
                'required_role' => 'wilaya_manager',
                'auto_transition' => false,
            ],
            [
                'code' => 'accepted',
                'name_ar' => 'مقبول وموجه رسمياً',
                'name_fr' => 'Admis et Affecté',
                'stage_order' => 5,
                'required_role' => 'wilaya_manager',
                'auto_transition' => false,
            ],
            [
                'code' => 'rejected',
                'name_ar' => 'طلب غير مقبول',
                'name_fr' => 'Candidature Refusée',
                'stage_order' => 99,
                'required_role' => 'wilaya_manager',
                'auto_transition' => false,
            ],
        ];

        foreach ($stages as $stage) {
            WorkflowStage::firstOrCreate(['code' => $stage['code']], $stage);
        }
    }
}
