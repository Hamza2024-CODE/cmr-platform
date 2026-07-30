<?php

namespace Database\Seeders;

use App\Models\SurveyQuestion;
use Illuminate\Database\Seeder;

class SurveyQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            // Step 1: General Info
            [
                'step' => 1,
                'question_key' => 'gender',
                'title_ar' => 'الجنس',
                'type' => 'choice',
                'options' => [
                    ['val' => 'M', 'label' => 'ذكر', 'icon' => 'fa-mars'],
                    ['val' => 'F', 'label' => 'أنثى', 'icon' => 'fa-venus'],
                ],
                'is_required' => true,
                'sort_order' => 1,
            ],
            [
                'step' => 1,
                'question_key' => 'age_group',
                'title_ar' => 'الفئة العمرية',
                'type' => 'choice',
                'options' => [
                    ['val' => '15-18', 'label' => '15 - 18 سنة'],
                    ['val' => '19-25', 'label' => '19 - 25 سنة'],
                    ['val' => '26-35', 'label' => '26 - 35 سنة'],
                    ['val' => '36+', 'label' => 'أكثر من 35 سنة'],
                ],
                'is_required' => true,
                'sort_order' => 2,
            ],
            [
                'step' => 1,
                'question_key' => 'current_status',
                'title_ar' => 'الوضعية الحالية',
                'type' => 'choice',
                'options' => [
                    ['val' => 'student', 'label' => 'تلميذ / طالب'],
                    ['val' => 'job_seeker', 'label' => 'طالب شغل / بطال'],
                    ['val' => 'employed', 'label' => 'عامل / موظف'],
                    ['val' => 'freelancer', 'label' => 'حرفي / عمل حر'],
                ],
                'is_required' => true,
                'sort_order' => 3,
            ],
            [
                'step' => 1,
                'question_key' => 'education_level',
                'title_ar' => 'المستوى الدراسي',
                'type' => 'choice',
                'options' => [
                    ['val' => 'primary', 'label' => 'ابتدائي / متوسط'],
                    ['val' => 'secondary', 'label' => 'ثانوي'],
                    ['val' => 'university', 'label' => 'جامعي / معهد'],
                    ['val' => 'none', 'label' => 'بدون مستوى مؤهل'],
                ],
                'is_required' => true,
                'sort_order' => 4,
            ],

            // Step 2: Referral Source
            [
                'step' => 2,
                'question_key' => 'referral_source',
                'title_ar' => 'كيف تعرفت على برنامج صنعة؟',
                'type' => 'choice',
                'options' => [
                    ['val' => 'family_friends', 'label' => 'الأهل أو الأصدقاء', 'icon' => 'fa-users'],
                    ['val' => 'institution', 'label' => 'مؤسسة التكوين المهني', 'icon' => 'fa-building-columns'],
                    ['val' => 'social_media', 'label' => 'منصات التواصل الاجتماعي', 'icon' => 'fa-share-nodes'],
                    ['val' => 'media', 'label' => 'وسائل الإعلام والصحافة', 'icon' => 'fa-newspaper'],
                    ['val' => 'other', 'label' => 'طريقة أخرى', 'icon' => 'fa-circle-ellipsis'],
                ],
                'is_required' => true,
                'sort_order' => 5,
            ],

            // Step 3: Ratings
            [
                'step' => 3,
                'question_key' => 'rating_content',
                'title_ar' => 'تقييم محتوى التكوين والبرنامج',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 6,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_instructor_tech',
                'title_ar' => 'الكفاءة التقنية للمكوِّن والمؤطر',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 7,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_knowledge_transfer',
                'title_ar' => 'قدرة المكوِّن على نقل المعارف والتطبيق',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 8,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_time_punctuality',
                'title_ar' => 'احترام الوقت والبرنامج الزمني',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 9,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_equipment_status',
                'title_ar' => 'حالة التجهيزات والورشات',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 10,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_equipment_suitability',
                'title_ar' => 'مناسبة التجهيزات لمتطلبات التخصص',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 11,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_safety',
                'title_ar' => 'الأمن والسلامة داخل المؤسسة والورشة',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 12,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_raw_materials',
                'title_ar' => 'توفر المواد الأولية والمستلزمات',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 13,
            ],
            [
                'step' => 3,
                'question_key' => 'rating_duration',
                'title_ar' => 'مناسبة مدة التكوين والتربص',
                'type' => 'rating_5',
                'is_required' => true,
                'sort_order' => 14,
            ],

            // Step 4: Impact & Results
            [
                'step' => 4,
                'question_key' => 'impact_benefit',
                'title_ar' => 'مدى الاستفادة المباشرة من التكوين',
                'type' => 'choice',
                'options' => [
                    ['val' => 'high', 'label' => 'استفادة عالية جداً', 'icon' => 'fa-circle-check'],
                    ['val' => 'medium', 'label' => 'استفادة متوسطة', 'icon' => 'fa-circle-dot'],
                    ['val' => 'low', 'label' => 'استفادة محدودة', 'icon' => 'fa-circle-minus'],
                ],
                'is_required' => true,
                'sort_order' => 15,
            ],
            [
                'step' => 4,
                'question_key' => 'impact_sustainable_job',
                'title_ar' => 'هل المهنة توفر فرص عمل مستدامة؟',
                'type' => 'choice',
                'options' => [
                    ['val' => 'yes', 'label' => 'نعم، فرص واعدة جداً', 'icon' => 'fa-briefcase'],
                    ['val' => 'maybe', 'label' => 'فرص متوسطة / حسب المنطقة', 'icon' => 'fa-location-dot'],
                    ['val' => 'no', 'label' => 'فرص محدودة', 'icon' => 'fa-triangle-exclamation'],
                ],
                'is_required' => true,
                'sort_order' => 16,
            ],
            [
                'step' => 4,
                'question_key' => 'impact_further_training',
                'title_ar' => 'هل تفكر في متابعة تكوين أعمق لاحقاً؟',
                'type' => 'choice',
                'options' => [
                    ['val' => 'yes', 'label' => 'نعم، بالتأكيد', 'icon' => 'fa-graduation-cap'],
                    ['val' => 'maybe', 'label' => 'ربما في المستقبل', 'icon' => 'fa-clock'],
                    ['val' => 'no', 'label' => 'لا، أكتفي بهذا القدر', 'icon' => 'fa-circle-xmark'],
                ],
                'is_required' => true,
                'sort_order' => 17,
            ],
            [
                'step' => 4,
                'question_key' => 'impact_started_business',
                'title_ar' => 'هل بدأت نشاطاً اقتصادياً أو مشروعاً خاصاً؟',
                'type' => 'choice',
                'options' => [
                    ['val' => 'started', 'label' => 'بدأت بالفعل مشروعاً', 'icon' => 'fa-rocket'],
                    ['val' => 'planning', 'label' => 'أخطط للبدء قريباً', 'icon' => 'fa-lightbulb'],
                    ['val' => 'not_yet', 'label' => 'لم أبدأ بعد', 'icon' => 'fa-pause'],
                ],
                'is_required' => true,
                'sort_order' => 18,
            ],
        ];

        foreach ($questions as $q) {
            SurveyQuestion::updateOrCreate(
                ['question_key' => $q['question_key']],
                $q
            );
        }
    }
}
