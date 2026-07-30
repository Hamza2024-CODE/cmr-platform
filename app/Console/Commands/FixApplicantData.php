<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class FixApplicantData extends Command
{
    protected $signature = 'san3a:fix-applicant-data {--limit= : Limit number of applicants to fix} {--chunk=2000 : Chunk size}';
    protected $description = 'Fast fix for gender and date_of_birth using Algerian NIN';

    public function handle(): int
    {
        $limit     = $this->option('limit') ? (int) $this->option('limit') : null;
        $chunkSize = (int) $this->option('chunk');

        $total = DB::table('applicants')->count();
        $this->info("🔧 Fixing gender and date_of_birth for {$total} applicant records...");

        $bar = $this->output->createProgressBar($limit ?? $total);
        $bar->start();

        $updatedCount    = 0;
        $fixedGenderCount = 0;
        $fixedDobCount   = 0;
        $processed       = 0;

        DB::table('applicants')
            ->select(['id', 'nin_encrypted', 'nin_last4', 'prenom_ar', 'gender', 'date_of_birth'])
            ->orderBy('id')
            ->chunk($chunkSize, function ($rows) use (
                &$updatedCount, &$fixedGenderCount, &$fixedDobCount, &$processed,
                $bar, $limit
            ) {
                $updates = [];

                foreach ($rows as $row) {
                    if ($limit && $processed >= $limit) {
                        return false; // stop chunking
                    }
                    $processed++;

                    // Decrypt NIN
                    $nin = null;
                    if (!empty($row->nin_encrypted)) {
                        try {
                            $nin = Crypt::decryptString($row->nin_encrypted);
                        } catch (\Throwable $e) {
                            $nin = null;
                        }
                    }

                    $newGender = null;
                    $newDob    = null;

                    // 1. Parse NIN
                    if ($nin && strlen($nin) >= 7 && ctype_digit(substr($nin, 0, 7))) {
                        $firstChar = $nin[0];
                        if ($firstChar === '1') $newGender = 'M';
                        elseif ($firstChar === '2') $newGender = 'F';

                        $yy = (int) substr($nin, 1, 2);
                        $mm = (int) substr($nin, 3, 2);
                        $dd = (int) substr($nin, 5, 2);
                        $fullYear = ($yy <= 26) ? (2000 + $yy) : (1900 + $yy);

                        if ($mm >= 1 && $mm <= 12 && $dd >= 1 && $dd <= 31 && checkdate($mm, $dd, $fullYear)) {
                            $newDob = sprintf('%04d-%02d-%02d', $fullYear, $mm, $dd);
                        }
                    }

                    // Fallback gender from Arabic first name
                    if (!$newGender) {
                        $newGender = $this->guessGenderFromName(trim($row->prenom_ar));
                    }

                    $updateData = ['id' => $row->id];
                    $dirty = false;

                    if ($newGender && $row->gender !== $newGender) {
                        $updateData['gender'] = $newGender;
                        $fixedGenderCount++;
                        $dirty = true;
                    } else {
                        $updateData['gender'] = $row->gender ?? 'M';
                    }

                    $currentDob = $row->date_of_birth ? substr($row->date_of_birth, 0, 10) : null;
                    if ($newDob && $currentDob !== $newDob) {
                        $updateData['date_of_birth'] = $newDob;
                        $fixedDobCount++;
                        $dirty = true;
                    } else {
                        $updateData['date_of_birth'] = $row->date_of_birth;
                    }

                    if ($dirty) {
                        $updates[] = $updateData;
                        $updatedCount++;
                    }

                    $bar->advance();
                }

                // Bulk UPDATE using CASE/WHEN
                if (!empty($updates)) {
                    $ids = array_column($updates, 'id');
                    $placeholders = implode(',', array_fill(0, count($ids), '?'));

                    $genderCase = '';
                    $dobCase    = '';
                    $bindings   = [];

                    foreach ($updates as $u) {
                        $genderCase .= " WHEN ? THEN ?";
                        $bindings[] = $u['id'];
                        $bindings[] = $u['gender'] ?? 'M';
                    }
                    foreach ($updates as $u) {
                        $dobCase .= " WHEN ? THEN ?";
                        $bindings[] = $u['id'];
                        $bindings[] = $u['date_of_birth'];
                    }
                    foreach ($ids as $id) {
                        $bindings[] = $id;
                    }

                    DB::statement(
                        "UPDATE applicants SET
                            gender = CASE id {$genderCase} END,
                            date_of_birth = CASE id {$dobCase} END
                         WHERE id IN ({$placeholders})",
                        $bindings
                    );
                }
            });

        $bar->finish();
        $this->newLine(2);
        $this->info('✅ Fix completed!');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $processed],
                ['Updated Records', $updatedCount],
                ['Gender Corrected', $fixedGenderCount],
                ['DOB Corrected', $fixedDobCount],
            ]
        );

        return self::SUCCESS;
    }

    private function guessGenderFromName(string $prenom): string
    {
        static $malePrefixes = [
            'عبد', 'محمد', 'أحمد', 'احمد', 'مصطفى', 'مصطفي', 'علي', 'عمر', 'إبراهيم', 'ابراهيم',
            'أيمن', 'ايمن', 'إلياس', 'الياس', 'حسين', 'حسن', 'يوسف', 'خالد', 'وليد', 'عثمان',
            'أسامة', 'اسامة', 'صالح', 'حمزة', 'حمزه', 'ياسين', 'هشام', 'طارق', 'بلال', 'فاروق',
            'عصام', 'عيسى', 'عيسي', 'كمال', 'سمير', 'رشيد', 'عادل', 'سفيان', 'رضوان', 'توفيق',
            'مراد', 'نبيل', 'زياد', 'سليم', 'أمين', 'امين', 'شريف', 'إسلام', 'اسلام', 'طه',
            'رياض', 'فؤاد', 'جمال', 'ربيع', 'سيد', 'عمار', 'معتز', 'مهدي', 'محسن', 'بدر',
            'منير', 'بشير', 'توهامي', 'مصباح', 'مزيان', 'قدور',
        ];
        static $femaleNames = [
            'سارة', 'ساره', 'فاطمة', 'فاطمه', 'مريم', 'عائشة', 'عائشه', 'أمينة', 'امينة', 'امينه',
            'خديجة', 'خديجه', 'ياسمين', 'زينب', 'أسماء', 'اسماء', 'نورة', 'نوره', 'ليلى', 'ليلي',
            'إيمان', 'ايمان', 'سميرة', 'سميره', 'إلهام', 'الهام', 'نعيمة', 'نعيمه', 'فتيحة', 'فتيحه',
            'كوثر', 'منال', 'صفاء', 'هاجر', 'حنان', 'رشيدة', 'رشيده', 'زهراء', 'منى', 'مني',
            'سهام', 'حسناء', 'وسيلة', 'وسيله', 'نوال', 'شيماء', 'نجاة', 'نجاه', 'لطيفة', 'لطيفه',
            'جميلة', 'جميله', 'حفيظة', 'حفيظه', 'وفاء', 'سليمة', 'سليمه', 'نادية', 'ناديه', 'خيرة', 'خيره',
            'زبيدة', 'زبيده', 'وهيبة', 'وهيبه', 'فايزة', 'فايزه', 'حليمة', 'حليمه', 'سعيدة', 'سعيده', 'سعاد',
            'أميرة', 'اميرة', 'اميره', 'بشرى', 'بشري', 'دنيا', 'رباب', 'رحمة', 'رحمه', 'رضوى', 'رضوي',
            'روعة', 'روعه', 'ريمة', 'ريمه', 'سناء', 'سوزان', 'شادية', 'شاديه', 'شروق', 'عبير',
            'غادة', 'غاده', 'فيروز', 'لمياء', 'ماجدة', 'ماجده', 'مروى', 'مروي', 'نصيرة', 'نصيره',
            'هدى', 'هدي', 'هند', 'يسرى', 'يسري', 'خلود', 'وردة', 'ورده', 'سمية', 'سميه',
            'حياة', 'عفاف', 'حكيمة', 'حكيمه', 'كريمة', 'كريمه', 'دليلة', 'دليله', 'نبيلة', 'نبيله',
            'رحيمة', 'رحيمه', 'زكية', 'زكيه', 'عزيزة', 'عزيزه', 'فضيلة', 'فضيله', 'مبروكة', 'مبروكه',
            'احلام', 'أحلام', 'رزيقة', 'رزيقه',
        ];

        foreach ($malePrefixes as $p) {
            if (str_starts_with($prenom, $p)) return 'M';
        }
        if (in_array($prenom, $femaleNames, true)) return 'F';
        return 'M';
    }
}
