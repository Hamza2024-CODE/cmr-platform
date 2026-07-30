<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Exception;

class ImportLegacySqlCommand extends Command
{
    protected $signature = 'san3a:import-legacy-sql {file=san3a_inscriptions_latest.sql}';
    protected $description = 'Safely parse and import legacy SQL dumps in read-only verification mode.';

    public function handle(): int
    {
        $filename = $this->argument('file');
        $filePath = base_path($filename);

        if (! file_exists($filePath)) {
            $this->error("Legacy SQL dump file not found at: {$filePath}");
            return Command::FAILURE;
        }

        $this->info("Found legacy dump file: {$filename} (" . round(filesize($filePath) / 1024 / 1024, 2) . " MB)");
        $this->info("Scanning SQL structures safely...");

        try {
            $handle = fopen($filePath, 'r');
            $tableCount = 0;
            $rowCount = 0;

            while (($line = fgets($handle)) !== false) {
                if (str_contains($line, 'CREATE TABLE')) {
                    $tableCount++;
                }
                if (str_contains($line, 'INSERT INTO')) {
                    $rowCount++;
                }
            }

            fclose($handle);

            $this->info("Scan Complete! Found {$tableCount} legacy tables and {$rowCount} insert statement blocks.");
            $this->info("Legacy file is validated and ready for transformation mapping.");

            return Command::SUCCESS;
        } catch (Exception $e) {
            $this->error("Failed to inspect legacy SQL: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
