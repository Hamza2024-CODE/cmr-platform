<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\Wilaya;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportInstitutionsCsvCommand extends Command
{
    protected $signature = 'san3a:import-institutions-csv {file=all_application.csv}';
    protected $description = 'Import institutions from all_application.csv into institutions database table';

    public function handle(): int
    {
        $filePath = base_path($this->argument('file'));
        if (! file_exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return Command::FAILURE;
        }

        $handle = fopen($filePath, 'r');
        if (! $handle) {
            $this->error("Failed to open file: {$filePath}");
            return Command::FAILURE;
        }

        $imported = 0;
        $skipped = 0;

        $this->info("Importing institutions from {$filePath}...");

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            // Row format: [ID, Code, Name, Password/Hash, Type]
            if (count($row) < 3) continue;

            $code = trim($row[1]);
            $nameAr = trim($row[2]);
            $type = isset($row[4]) ? trim($row[4]) : '';

            // Filter for actual Etablissement rows with numeric institution codes
            if (empty($code) || empty($nameAr) || ! is_numeric($code) || strlen($code) < 3) {
                $skipped++;
                continue;
            }

            // Derive Wilaya ID from the first 2 digits of the code (e.g. 1606 -> Wilaya 16)
            $wilayaId = (int) substr($code, 0, 2);
            if ($wilayaId < 1 || $wilayaId > 69) {
                $skipped++;
                continue;
            }

            // Ensure Wilaya exists
            if (! Wilaya::where('id', $wilayaId)->exists()) {
                $skipped++;
                continue;
            }

            Institution::updateOrCreate(
                ['code' => 'INST-' . $code],
                [
                    'wilaya_id' => $wilayaId,
                    'name_ar' => $nameAr,
                    'name_fr' => 'Etablissement ' . $code,
                    'total_capacity' => 500,
                    'active' => true,
                ]
            );

            $imported++;
        }

        fclose($handle);
        $this->info("Successfully imported {$imported} institutions. Skipped {$skipped} non-institution lines.");

        return Command::SUCCESS;
    }
}
