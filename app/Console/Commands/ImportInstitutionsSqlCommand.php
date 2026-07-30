<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\Wilaya;
use Illuminate\Console\Command;

class ImportInstitutionsSqlCommand extends Command
{
    protected $signature = 'san3a:import-institutions-sql {file=institutions.sql}';
    protected $description = 'Import 100% official institutions and directorates from institutions.sql into institutions database table';

    public function handle(): int
    {
        $filePath = base_path($this->argument('file'));
        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return Command::FAILURE;
        }

        $content = file_get_contents($filePath);
        $this->info("Parsing and importing official institutions from {$filePath}...");

        // Extract INSERT INTO statements
        preg_match_all("/INSERT INTO `institutions` \([^)]+\) VALUES\s*([\s\S]+?);/i", $content, $matches);

        if (empty($matches[1])) {
            $this->error("No INSERT statements found in {$filePath}");
            return Command::FAILURE;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($matches[1] as $valuesBlock) {
            // Split tuples
            preg_match_all("/\(([^()]+(?:\(.*?\)[^()]*)*)\)/s", $valuesBlock, $tupleMatches);

            foreach ($tupleMatches[1] as $tuple) {
                // Parse CSV values from SQL tuple
                $fields = str_getcsv($tuple, ',', "'");
                if (count($fields) < 4) continue;

                $code = trim($fields[0]);
                $nameAr = trim($fields[1]);
                $type = isset($fields[2]) ? trim($fields[2]) : '';
                $address = isset($fields[3]) ? trim($fields[3]) : '';
                $commune = isset($fields[5]) ? trim($fields[5]) : '';
                $phone = isset($fields[6]) ? trim($fields[6]) : '';
                $fax = isset($fields[7]) ? trim($fields[7]) : '';
                $email = isset($fields[8]) ? trim($fields[8]) : '';
                $capTheo = isset($fields[11]) ? (int) $fields[11] : 0;
                $capReal = isset($fields[12]) ? (int) $fields[12] : 0;

                if (empty($code) || empty($nameAr)) {
                    $skipped++;
                    continue;
                }

                // Determine Wilaya ID from code prefix (e.g. 2001 -> Wilaya 20, 1606 -> Wilaya 16)
                $wilayaId = 16; // default Alger
                if (is_numeric(substr($code, 0, 2))) {
                    $possibleWilaya = (int) substr($code, 0, 2);
                    if ($possibleWilaya >= 1 && $possibleWilaya <= 69) {
                        $wilayaId = $possibleWilaya;
                    }
                }

                // If code is non-numeric (e.g. PE7WL), map to commune/address or Wilaya 20 if Saida mentioned
                if (! is_numeric(substr($code, 0, 2))) {
                    if (str_contains($nameAr, 'سعيدة') || str_contains($address, 'سعيدة') || str_contains($commune, 'سعيدة')) {
                        $wilayaId = 20;
                    }
                }

                // Ensure Wilaya exists
                if (! Wilaya::where('id', $wilayaId)->exists()) {
                    $wilayaId = 16;
                }

                Institution::updateOrCreate(
                    ['code' => $code],
                    [
                        'wilaya_id' => $wilayaId,
                        'name_ar' => $nameAr,
                        'name_fr' => $type ?: 'Institution ' . $code,
                        'institution_type' => $type,
                        'address' => $address,
                        'commune' => $commune,
                        'phone' => $phone,
                        'fax' => $fax,
                        'email' => $email,
                        'capacity_theoretical' => $capTheo,
                        'capacity_real' => $capReal,
                        'total_capacity' => max($capTheo, $capReal, 300),
                        'active' => true,
                    ]
                );

                $imported++;
            }
        }

        $this->info("Successfully imported {$imported} official institutions and directorates from institutions.sql!");

        return Command::SUCCESS;
    }
}
