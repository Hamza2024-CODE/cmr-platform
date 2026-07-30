<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\Branch;
use App\Models\BranchOpeningPv;
use App\Models\Institution;
use App\Models\Placement;
use App\Models\RegistrationCampaign;
use App\Models\Specialite;
use App\Models\User;
use App\Models\Wilaya;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BranchPvTest extends TestCase
{
    use RefreshDatabase;

    protected Wilaya $wilayaAlgiers;
    protected Wilaya $wilayaOran;
    protected Institution $instAlgiers;
    protected Institution $instOran;
    protected Specialite $specDevWeb;
    protected User $userAlgiersManager;
    protected User $userOranManager;
    protected Branch $branchAlgiers1;
    protected Branch $branchOran1;
    protected RegistrationCampaign $campaign;

    protected function setUp(): void
    {
        parent::setUp();

        $this->wilayaAlgiers = Wilaya::create(['id' => 16, 'code' => '16', 'name_ar' => 'الجزائر', 'name_fr' => 'Alger']);
        $this->wilayaOran = Wilaya::create(['id' => 31, 'code' => '31', 'name_ar' => 'وهران', 'name_fr' => 'Oran']);

        $academicYear = AcademicYear::create([
            'code' => '2025/2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_current' => true,
        ]);

        $this->campaign = RegistrationCampaign::create([
            'academic_year_id' => $academicYear->id,
            'code' => 'CAMP-2026',
            'name_ar' => 'دورة 2026',
            'name_fr' => 'Session 2026',
            'start_date' => '2026-01-01',
            'end_date' => '2026-02-28',
            'status' => 'active',
        ]);

        $this->instAlgiers = Institution::create([
            'wilaya_id' => 16,
            'code' => 'INSFP-16-01',
            'name_ar' => 'المعهد الوطني المتخصص الجزائر',
            'name_fr' => 'INSFP Alger',
        ]);

        $this->instOran = Institution::create([
            'wilaya_id' => 31,
            'code' => 'INSFP-31-01',
            'name_ar' => 'المعهد الوطني المتخصص وهران',
            'name_fr' => 'INSFP Oran',
        ]);

        $this->specDevWeb = Specialite::create([
            'code' => 'DEV-WEB',
            'name_ar' => 'تطوير المواقع',
            'name_fr' => 'Web Dev',
        ]);

        $this->userAlgiersManager = User::create([
            'public_id' => (string) Str::uuid(),
            'name' => 'مدير الجزائر',
            'username' => 'mgr_algers',
            'full_name' => 'مدير ولاية الجزائر',
            'email' => 'algers@san3a.dz',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'wilaya_id' => 16,
        ]);

        $this->userOranManager = User::create([
            'public_id' => (string) Str::uuid(),
            'name' => 'مدير وهران',
            'username' => 'mgr_oran',
            'full_name' => 'مدير ولاية وهران',
            'email' => 'oran@san3a.dz',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'wilaya_id' => 31,
        ]);

        $this->branchAlgiers1 = Branch::create([
            'institution_id' => $this->instAlgiers->id,
            'specialite_id' => $this->specDevWeb->id,
            'code' => 'F01-ALG',
            'name' => 'الفوج 01',
            'capacity' => 30,
        ]);

        $this->branchOran1 = Branch::create([
            'institution_id' => $this->instOran->id,
            'specialite_id' => $this->specDevWeb->id,
            'code' => 'F01-ORN',
            'name' => 'الفوج 01 وهران',
            'capacity' => 30,
        ]);
    }

    public function test_wilaya_manager_can_only_see_their_wilaya_branches()
    {
        $response = $this->actingAs($this->userAlgiersManager)->get('/admin/branches');

        $response->assertStatus(200)
            ->assertSee('المعهد الوطني المتخصص الجزائر')
            ->assertDontSee('الفوج 01 وهران');
    }

    public function test_cannot_create_pv_for_institution_outside_user_wilaya()
    {
        $response = $this->actingAs($this->userAlgiersManager)
            ->get('/admin/branch-pv/create/' . $this->branchOran1->id);

        $response->assertStatus(403);
    }

    public function test_trainee_counts_are_calculated_server_side()
    {
        // Create 2 applicants (1 male, 1 female) with valid NIN, names, phone and email
        $appMale = Applicant::create([
            'public_id' => (string) Str::uuid(),
            'nin' => '16476891866',
            'nom_ar' => 'محمد',
            'prenom_ar' => 'بن علي',
            'nom_fr' => 'BENALI',
            'prenom_fr' => 'Mohamed',
            'phone' => '0550123456',
            'email' => 'm1@test.com',
            'gender' => 'M',
            'date_of_birth' => '2004-05-12',
        ]);

        $appFemale = Applicant::create([
            'public_id' => (string) Str::uuid(),
            'nin' => '16476891867',
            'nom_ar' => 'فاطمة',
            'prenom_ar' => 'الزهراء',
            'nom_fr' => 'ZOHRA',
            'prenom_fr' => 'Fatima',
            'phone' => '0550123457',
            'email' => 'f1@test.com',
            'gender' => 'F',
            'date_of_birth' => '2005-08-20',
        ]);

        $applMale = Application::create([
            'public_id' => (string) Str::uuid(),
            'applicant_id' => $appMale->id,
            'registration_campaign_id' => $this->campaign->id,
            'tracking_number' => 'ALG-001',
            'wilaya_id' => 16,
            'specialite_id' => $this->specDevWeb->id,
            'status' => 'accepted',
        ]);

        $applFemale = Application::create([
            'public_id' => (string) Str::uuid(),
            'applicant_id' => $appFemale->id,
            'registration_campaign_id' => $this->campaign->id,
            'tracking_number' => 'ALG-002',
            'wilaya_id' => 16,
            'specialite_id' => $this->specDevWeb->id,
            'status' => 'accepted',
        ]);

        Placement::create([
            'application_id' => $applMale->id,
            'institution_id' => $this->instAlgiers->id,
            'specialite_id' => $this->specDevWeb->id,
            'branch_id' => $this->branchAlgiers1->id,
            'status' => 'confirmed',
        ]);

        Placement::create([
            'application_id' => $applFemale->id,
            'institution_id' => $this->instAlgiers->id,
            'specialite_id' => $this->specDevWeb->id,
            'branch_id' => $this->branchAlgiers1->id,
            'status' => 'confirmed',
        ]);

        // Attempt to pass forged counts from frontend (total=999, female=999)
        $payload = [
            'branch_id' => $this->branchAlgiers1->id,
            'pv_number' => 'PV-2026-001',
            'pv_date' => '2026-03-15',
            'qualification_level' => 'الخامس',
            'training_start_date' => '2026-02-15',
            'training_end_date' => '2028-08-14',
            'total_trainees' => 999,
            'female_trainees' => 999,
        ];

        $response = $this->actingAs($this->userAlgiersManager)
            ->post('/admin/branch-pv', $payload);

        $response->assertRedirect();

        // Verify database holds strict server-side calculated numbers (total=2, female=1)
        $this->assertDatabaseHas('branch_pvs', [
            'pv_number' => 'PV-2026-001',
            'total_trainees' => 2,
            'female_trainees' => 1,
        ]);
    }

    public function test_pv_stores_snapshot_data_properly()
    {
        $pv = BranchOpeningPv::create([
            'branch_id' => $this->branchAlgiers1->id,
            'institution_id' => $this->instAlgiers->id,
            'specialite_id' => $this->specDevWeb->id,
            'wilaya_id' => 16,
            'pv_number' => 'PV-SNAPSHOT-99',
            'pv_date' => '2026-03-15',
            'training_start_date' => '2026-02-15',
            'training_end_date' => '2028-08-14',
            'total_trainees' => 5,
            'female_trainees' => 2,
            'snapshot_data' => [
                'institution' => ['name_ar' => 'معهد تجريبي'],
                'trainees' => [],
            ],
        ]);

        $response = $this->actingAs($this->userAlgiersManager)
            ->get('/admin/branch-pv/' . $pv->public_id);

        $response->assertStatus(200)
            ->assertSee('PV-SNAPSHOT-99')
            ->assertSee('معهد تجريبي');
    }

    public function test_print_view_renders_official_government_layout()
    {
        $pv = BranchOpeningPv::create([
            'branch_id' => $this->branchAlgiers1->id,
            'institution_id' => $this->instAlgiers->id,
            'specialite_id' => $this->specDevWeb->id,
            'wilaya_id' => 16,
            'pv_number' => 'PV-PRINT-007',
            'pv_date' => '2026-03-15',
            'training_start_date' => '2026-02-15',
            'training_end_date' => '2028-08-14',
            'total_trainees' => 30,
            'female_trainees' => 12,
            'snapshot_data' => [
                'wilaya' => ['name_ar' => 'الجزائر'],
                'institution' => ['name_ar' => 'المعهد الوطني المتخصص الجزائر'],
                'specialite' => ['name_ar' => 'تطوير المواقع', 'code' => 'DEV-WEB'],
                'branch' => ['name' => 'الفوج 01'],
                'trainees' => [
                    [
                        'index' => 1,
                        'registration_number' => 'REG-1001',
                        'nin_last4' => '1234',
                        'last_name' => 'أكرنش',
                        'first_name' => 'محمد لوتاس',
                        'birth_date' => '2006/05/20',
                        'birth_place' => 'المرادية - الجزائر',
                        'education_level' => 'الثالثة ثانوي',
                        'father_name' => 'سمير',
                        'mother_last_name' => 'بن عبد السلام',
                        'mother_first_name' => 'سهيلة',
                        'contract_number' => '79',
                        'contract_date' => '2026/02/09',
                        'employer' => 'أتم موبيليس',
                    ]
                ],
            ],
        ]);

        $response = $this->actingAs($this->userAlgiersManager)
            ->get('/admin/branch-pv/' . $pv->public_id . '/print');

        $response->assertStatus(200)
            ->assertSee('محضر فتح الفرع')
            ->assertSee('الجمهورية الجزائرية الديمقراطية الشعبية')
            ->assertSee('أكرنش')
            ->assertSee('محمد لوتاس');
    }
}
