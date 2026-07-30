<?php

namespace Tests\Feature;

use App\Models\Wilaya;
use App\Models\Specialite;
use App\Models\SurveyQuestion;
use App\Models\SurveyResponse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SurveyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create sample Wilaya and Specialite
        Wilaya::create(['id' => 16, 'code' => '16', 'name_ar' => 'الجزائر', 'name_fr' => 'Alger']);
        Specialite::create(['code' => 'DEV-WEB', 'name_ar' => 'تطوير المواقع', 'name_fr' => 'Web Dev']);
    }

    public function test_it_can_fetch_survey_questions_api()
    {
        SurveyQuestion::create([
            'step' => 1,
            'question_key' => 'gender',
            'title_ar' => 'الجنس',
            'type' => 'choice',
            'active' => true,
        ]);

        $response = $this->getJson('/api/survey/questions');

        $response->assertStatus(200)
            ->assertJsonStructure(['questions', 'wilayas', 'specialites']);
    }

    public function test_it_validates_survey_submission()
    {
        $response = $this->postJson('/survey/submit', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['gender', 'wilaya_id', 'specialite_name', 'overall_score']);
    }

    public function test_it_stores_valid_survey_submission()
    {
        $payload = [
            'gender' => 'M',
            'wilaya_id' => 16,
            'specialite_name' => 'تطوير المواقع',
            'age_group' => '19-25',
            'current_status' => 'student',
            'education_level' => 'university',
            'referral_source' => 'social_media',
            'ratings' => [
                'rating_content' => 5,
                'rating_instructor_tech' => 5,
                'rating_knowledge_transfer' => 4,
                'rating_time_punctuality' => 5,
                'rating_equipment_status' => 4,
                'rating_equipment_suitability' => 4,
                'rating_safety' => 5,
                'rating_raw_materials' => 4,
                'rating_duration' => 5,
            ],
            'impact_answers' => [
                'impact_benefit' => 'high',
                'impact_sustainable_job' => 'yes',
                'impact_further_training' => 'yes',
                'impact_started_business' => 'planning',
            ],
            'overall_score' => 9,
            'recommend' => 'yes',
            'suggested_period' => 'دورة أكتوبر 2026',
            'positive_notes' => 'برنامج ممتاذ لتكوين الشباب',
            'improvement_notes' => 'زيادة حصص التطبيقي',
            'difficulties_notes' => 'لا يوجد',
            'completion_time_seconds' => 120,
        ];

        $response = $this->postJson('/survey/submit', $payload);

        $response->assertStatus(201)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('survey_responses', [
            'gender' => 'M',
            'wilaya_id' => 16,
            'specialite_name' => 'تطوير المواقع',
            'overall_score' => 9,
            'recommend' => 'yes',
        ]);
    }

    public function test_it_handles_idempotency_to_prevent_duplicate_submissions()
    {
        $payload = [
            'gender' => 'F',
            'wilaya_id' => 16,
            'specialite_name' => 'تطوير المواقع',
            'age_group' => '19-25',
            'current_status' => 'student',
            'education_level' => 'university',
            'referral_source' => 'family_friends',
            'ratings' => [
                'rating_content' => 4,
                'rating_instructor_tech' => 4,
                'rating_knowledge_transfer' => 4,
                'rating_time_punctuality' => 4,
                'rating_equipment_status' => 4,
                'rating_equipment_suitability' => 4,
                'rating_safety' => 4,
                'rating_raw_materials' => 4,
                'rating_duration' => 4,
            ],
            'impact_answers' => [
                'impact_benefit' => 'medium',
                'impact_sustainable_job' => 'maybe',
                'impact_further_training' => 'maybe',
                'impact_started_business' => 'not_yet',
            ],
            'overall_score' => 8,
            'recommend' => 'yes',
            'completion_time_seconds' => 90,
        ];

        $idempotencyKey = 'idem_unique_test_key_99';

        $res1 = $this->withHeaders(['X-Idempotency-Key' => $idempotencyKey])->postJson('/survey/submit', $payload);
        $res1->assertStatus(201);

        $res2 = $this->withHeaders(['X-Idempotency-Key' => $idempotencyKey])->postJson('/survey/submit', $payload);
        $res2->assertStatus(201);

        $this->assertEquals(1, SurveyResponse::count());
    }

    public function test_guests_cannot_access_admin_survey_dashboard()
    {
        $response = $this->get('/admin/survey');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_survey_dashboard()
    {
        $user = User::create([
            'public_id' => (string) Str::uuid(),
            'name' => 'Admin Test',
            'username' => 'admin_test',
            'full_name' => 'مدير النظام الاختبار',
            'email' => 'admin_test@san3a.dz',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/admin/survey');
        $response->assertStatus(200);
    }
}
