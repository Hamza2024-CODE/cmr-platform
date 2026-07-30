<?php

namespace Tests\Feature;

use App\Models\Specialite;
use App\Models\Wilaya;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_can_register_new_candidate_application_successfully(): void
    {
        $wilaya = Wilaya::first();
        $specialite = Specialite::first();

        $payload = [
            'nin' => '100123456789012345',
            'nom_ar' => 'بن علي',
            'prenom_ar' => 'محمد',
            'nom_fr' => 'BENALI',
            'prenom_fr' => 'MOHAMED',
            'date_of_birth' => '2005-06-15',
            'gender' => 'M',
            'phone' => '0661234567',
            'email' => 'candidate.test@vocation.gov.dz',
            'wilaya_id' => $wilaya->id,
            'specialite_id' => $specialite->id,
        ];

        $response = $this->postJson('/api/v1/applications/register', $payload, [
            'Idempotency-Key' => 'test-key-uuid-1001',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['tracking_number', 'public_id', 'status'],
            ]);

        $this->assertDatabaseHas('applicants', [
            'phone' => '+213661234567',
            'email' => 'candidate.test@vocation.gov.dz',
        ]);

        $trackingNumber = $response->json('data.tracking_number');

        $trackResponse = $this->get("/track?tracking_number={$trackingNumber}");
        $trackResponse->assertStatus(200)
            ->assertSee($trackingNumber)
            ->assertSee('بن علي');
    }
}
