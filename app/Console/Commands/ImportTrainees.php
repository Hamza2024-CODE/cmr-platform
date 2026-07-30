<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ImportTrainees extends Command
{
    protected $signature   = 'san3a:import-trainees
                                {--wilaya= : Import only a specific wilaya_id}
                                {--limit=  : Limit number of records to import (for testing)}
                                {--skip-existing : Skip records already in applicants table by email}
                                {--dry-run : Run without actually inserting data}';

    protected $description = 'Import trainees from san3a_inscriptions (old SIGM system) into the new applicants/applications tables';

    // Map old statut → new status
    private const STATUS_MAP = [
        'accepte'    => 'accepted',
        'en_attente' => 'pending',
        'refuse'     => 'rejected',
    ];

    public function handle(): int
    {
        $wilayaFilter  = $this->option('wilaya');
        $limit         = $this->option('limit') ? (int) $this->option('limit') : null;
        $skipExisting  = $this->option('skip-existing');
        $dryRun        = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('🔍 DRY-RUN mode — no data will be written.');
        }

        // ── 1. Ensure a campaign and academic year exist ────────────────────────
        $this->info('⚙  Ensuring academic year and campaign exist...');

        $academicYear = DB::table('academic_years')->where('code', '2025/2026')->first();
        if (! $academicYear) {
            if (! $dryRun) {
                $academicYearId = DB::table('academic_years')->insertGetId([
                    'code'       => '2025/2026',
                    'start_date' => '2025-09-01',
                    'end_date'   => '2026-07-31',
                    'is_current' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $academicYearId = 999;
            }
            $this->line("  → Created academic year 2025/2026 (id=$academicYearId)");
        } else {
            $academicYearId = $academicYear->id;
            $this->line("  → Academic year 2025/2026 already exists (id=$academicYearId)");
        }

        $campaign = DB::table('registration_campaigns')->where('code', 'CAMP-2025-SIGM')->first();
        if (! $campaign) {
            if (! $dryRun) {
                $campaignId = DB::table('registration_campaigns')->insertGetId([
                    'academic_year_id' => $academicYearId,
                    'code'             => 'CAMP-2025-SIGM',
                    'name_ar'          => 'حملة تسجيل 2025/2026 (مستوردة من SIGM)',
                    'name_fr'          => 'Campagne d\'inscription 2025/2026 (importée SIGM)',
                    'start_date'       => '2026-05-01',
                    'end_date'         => '2026-07-31',
                    'status'           => 'active',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            } else {
                $campaignId = 999;
            }
            $this->line("  → Created campaign CAMP-2025-SIGM (id=$campaignId)");
        } else {
            $campaignId = $campaign->id;
            $this->line("  → Campaign CAMP-2025-SIGM already exists (id=$campaignId)");
        }

        // ── 2. Load existing specialite / wilaya mappings ───────────────────────
        $hmacSecret = config('app.key');    // fallback to APP_KEY
        $hmacSecret = env('NIN_HMAC_SECRET', $hmacSecret);

        // ── 3. Build query for old table ────────────────────────────────────────
        $query = DB::table('san3a_inscriptions')
            ->select([
                'id', 'nom_ar', 'prenom_ar', 'nom_fr', 'prenom_fr',
                'nin', 'wilaya_id', 'specialite_id', 'telephone',
                'email', 'statut', 'IDetablissement', 'created_at',
            ]);

        if ($wilayaFilter) {
            $query->where('wilaya_id', (int) $wilayaFilter);
        }

        if ($limit) {
            $query->limit($limit);
        }

        $total = (clone $query)->count();
        $this->info("📊 Found {$total} record(s) to process.");

        // ── 4. Existing email cache (to detect duplicates) ──────────────────────
        $existingEmails = [];
        if ($skipExisting) {
            $existingEmails = DB::table('applicants')->pluck('email')->flip()->toArray();
            $this->line('  → Loaded ' . count($existingEmails) . ' existing emails for dedup.');
        }

        // ── 5. Iterate and insert ───────────────────────────────────────────────
        $inserted  = 0;
        $skipped   = 0;
        $failed    = 0;

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $query->orderBy('id')->chunk(500, function ($rows) use (
            $campaignId, $hmacSecret, $skipExisting,
            &$existingEmails, &$inserted, &$skipped, &$failed,
            $dryRun
        ) {
            $applicantRows   = [];
            $applicationRows = [];
            $chunkNinHmacs   = []; // within-chunk dedup

            foreach ($rows as $row) {
                // ── Email dedup ────────────────────────────────────────────────
                $email = strtolower(trim($row->email));
                if ($skipExisting && isset($existingEmails[$email])) {
                    $skipped++;
                    continue;
                }

                // ── NIN handling ───────────────────────────────────────────────
                $nin     = trim($row->nin);
                $last4   = strlen($nin) >= 4 ? substr($nin, -4) : str_pad($nin, 4, '0', STR_PAD_LEFT);
                $ninHmac = hash_hmac('sha256', $nin, $hmacSecret);

                // Skip within-chunk duplicates
                if (isset($chunkNinHmacs[$ninHmac])) {
                    $skipped++;
                    continue;
                }
                $chunkNinHmacs[$ninHmac] = true;

                // ── Parse date_of_birth from Algerian NIN (18 digits: G YY MM DD ...) ──
                $dob = null;
                $gender = 'M';

                if (strlen($nin) >= 7 && is_numeric(substr($nin, 0, 7))) {
                    $genderChar = substr($nin, 0, 1);
                    $gender = ($genderChar === '2') ? 'F' : 'M';

                    $yy = substr($nin, 1, 2);
                    $mm = substr($nin, 3, 2);
                    $dd = substr($nin, 5, 2);

                    $yearInt = (int) $yy;
                    $fullYear = ($yearInt <= 26) ? (2000 + $yearInt) : (1900 + $yearInt);
                    $monthInt = (int) $mm;
                    $dayInt = (int) $dd;

                    if ($monthInt >= 1 && $monthInt <= 12 && $dayInt >= 1 && $dayInt <= 31) {
                        if (checkdate($monthInt, $dayInt, $fullYear)) {
                            $dob = sprintf('%04d-%02d-%02d', $fullYear, $monthInt, $dayInt);
                        }
                    }
                }

                $dob = $dob ?? '2000-01-01';

                // ── Phone normalisation ─────────────────────────────────────────
                $phone = preg_replace('/\D/', '', trim($row->telephone));
                if (strlen($phone) === 9 && str_starts_with($phone, '5')) {
                    $phone = '0' . $phone;
                }

                $publicId = (string) Str::uuid();

                $applicantRows[] = [
                    'public_id'            => $publicId,
                    'nin_hmac'             => $ninHmac,
                    'nin_encrypted'        => $dryRun ? 'DRY-RUN' : Crypt::encryptString($nin),
                    'nin_last4'            => $last4,
                    'nom_ar'               => $row->nom_ar,
                    'prenom_ar'            => $row->prenom_ar,
                    'nom_fr'               => strtoupper(trim($row->nom_fr)),
                    'prenom_fr'            => ucwords(strtolower(trim($row->prenom_fr))),
                    'date_of_birth'        => $dob,
                    'gender'               => $gender,
                    'phone'                => $phone,
                    'email'                => $email,
                    'encryption_key_version' => 1,
                    'created_at'           => $row->created_at ?? now(),
                    'updated_at'           => $row->created_at ?? now(),
                ];

                $existingEmails[$email] = true;
            }

            if ($dryRun) {
                $inserted += count($applicantRows);
                $this->output->getFormatter(); // keep bar alive
                return;
            }

            // ── Bulk insert applicants ─────────────────────────────────────────
            if (! empty($applicantRows)) {
                DB::table('applicants')->insertOrIgnore($applicantRows);

                // Now fetch their IDs for applications
                $emails      = array_column($applicantRows, 'email');
                $newApplicants = DB::table('applicants')
                    ->whereIn('email', $emails)
                    ->get(['id', 'email', 'public_id'])
                    ->keyBy('email');

                // Re-join with original rows to get wilaya_id + specialite_id + statut
                foreach ($rows as $row) {
                    $email = strtolower(trim($row->email));
                    if (! isset($newApplicants[$email])) {
                        continue;
                    }
                    $applicant   = $newApplicants[$email];
                    $oldStatus   = $row->statut ?? 'en_attente';
                    $newStatus   = self::STATUS_MAP[$oldStatus] ?? 'pending';

                    // Skip if wilaya or specialite doesn't exist in new DB
                    $wilayaExists    = DB::table('wilayas')->where('id', $row->wilaya_id)->exists();
                    $specialiteExists = DB::table('specialites')->where('id', $row->specialite_id)->exists();
                    if (! $wilayaExists || ! $specialiteExists) {
                        continue;
                    }

                    $applicationRows[] = [
                        'public_id'               => (string) Str::uuid(),
                        'applicant_id'            => $applicant->id,
                        'registration_campaign_id' => $campaignId,
                        'tracking_number'         => strtoupper('IMP-' . str_pad($row->id, 6, '0', STR_PAD_LEFT)),
                        'wilaya_id'               => $row->wilaya_id,
                        'specialite_id'           => $row->specialite_id,
                        'status'                  => $newStatus,
                        'verification_token_hash' => null,
                        'created_at'              => $row->created_at ?? now(),
                        'updated_at'              => $row->created_at ?? now(),
                    ];
                }

                if (! empty($applicationRows)) {
                    // Ignore duplicate tracking numbers
                    DB::table('applications')->insertOrIgnore($applicationRows);
                }

                $inserted += count($applicantRows);
            }
        });

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ Import complete!");
        $this->table(
            ['Metric', 'Count'],
            [
                ['Inserted',  $inserted],
                ['Skipped',   $skipped],
                ['Failed',    $failed],
                ['Total',     $total],
            ]
        );

        if ($dryRun) {
            $this->warn('Note: DRY-RUN — no actual changes were made.');
        }

        return self::SUCCESS;
    }
}
