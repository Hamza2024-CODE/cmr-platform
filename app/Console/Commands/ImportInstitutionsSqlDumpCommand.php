<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\Wilaya;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportInstitutionsSqlDumpCommand extends Command
{
    protected $signature = 'san3a:import-institutions-sql {file=institutions (1).sql}';
    protected $description = 'Import 3,820 institutions directly from institutions (1).sql';

    public function handle()
    {
        $filePath = base_path($this->argument('file'));

        if (!file_exists($filePath)) {
            $this->error("SQL dump file not found at: {$filePath}");
            return 1;
        }

        $this->info("Importing institutions from: {$filePath}...");

        $wilayas = Wilaya::all();
        if ($wilayas->isEmpty()) {
            $this->warn("Wilayas table is empty. Running WilayaSeeder...");
            $this->call('db:seed', ['--class' => 'WilayaSeeder']);
            $wilayas = Wilaya::all();
        }

        $wilayaMapByCode = [];
        $wilayaMapByName = [];

        foreach ($wilayas as $w) {
            $codeStr = sprintf('%02d', $w->id);
            $wilayaMapByCode[$codeStr] = $w->id;

            $cleanName = trim(preg_replace('/^(ولاية|ولايـة)\s+/u', '', $w->name_ar));
            $wilayaMapByName[$cleanName] = $w->id;
            $wilayaMapByName[$w->name_ar] = $w->id;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $this->error("Could not open file {$filePath}");
            return 1;
        }

        $countProcessed = 0;
        $countInserted = 0;
        $countUpdated = 0;

        DB::beginTransaction();

        try {
            while (($line = fgets($handle)) !== false) {
                $line = trim($line);
                if (!str_starts_with($line, "('") || (!str_ends_with($line, "),") && !str_ends_with($line, ");"))) {
                    continue;
                }

                // Strip leading '(' and trailing '),'/');'
                $tupleStr = rtrim($line, ',;');
                $tupleStr = mb_substr($tupleStr, 1, mb_strlen($tupleStr) - 2);

                $fields = str_getcsv($tupleStr, ',', "'", "\\");
                if (count($fields) < 15) {
                    continue;
                }

                $code = substr(trim($fields[0]), 0, 90);
                $name = substr(trim($fields[1]), 0, 245);
                $type = substr(trim($fields[2]), 0, 140);
                $wilayaStr = trim($fields[3]);
                $municipality = substr(trim($fields[4]), 0, 140);
                $address = ($fields[5] !== 'NULL' && !empty($fields[5])) ? substr(trim($fields[5]), 0, 250) : null;
                $phone = ($fields[6] !== 'NULL' && !empty($fields[6])) ? substr(trim($fields[6]), 0, 240) : null;
                $email = ($fields[7] !== 'NULL' && !empty($fields[7])) ? substr(trim($fields[7]), 0, 240) : null;
                $website = ($fields[8] !== 'NULL' && !empty($fields[8])) ? substr(trim($fields[8]), 0, 240) : null;
                $lat = ($fields[9] !== 'NULL' && is_numeric($fields[9])) ? floatval($fields[9]) : null;
                $lng = ($fields[10] !== 'NULL' && is_numeric($fields[10])) ? floatval($fields[10]) : null;
                $status = ($fields[14] !== 'NULL') ? trim($fields[14]) : 'active';

                // Resolve Wilaya ID
                $wilayaId = null;
                $codePrefix = substr($code, 0, 2);
                if (ctype_digit($codePrefix) && isset($wilayaMapByCode[$codePrefix])) {
                    $wilayaId = $wilayaMapByCode[$codePrefix];
                } elseif (isset($wilayaMapByName[$wilayaStr])) {
                    $wilayaId = $wilayaMapByName[$wilayaStr];
                } else {
                    $cleanStr = trim(preg_replace('/^(ولاية|ولايـة)\s+/u', '', $wilayaStr));
                    if (isset($wilayaMapByName[$cleanStr])) {
                        $wilayaId = $wilayaMapByName[$cleanStr];
                    }
                }

                if (!$wilayaId) {
                    $wilayaId = 1;
                }

                // Capacity heuristic
                $totalCapacity = 300;
                if (str_contains($type, 'معهد وطني') || str_contains($name, 'المعهد الوطني')) {
                    $totalCapacity = 800;
                } elseif (str_contains($type, 'خاصة') || str_contains($name, 'خاصة')) {
                    $totalCapacity = 150;
                } elseif (str_contains($type, 'مديرية')) {
                    $totalCapacity = 50;
                }

                $inst = Institution::updateOrCreate(
                    ['code' => $code],
                    [
                        'wilaya_id' => $wilayaId,
                        'name_ar' => $name,
                        'name_fr' => $name,
                        'institution_type' => $type,
                        'commune' => $municipality,
                        'address' => $address,
                        'phone' => $phone,
                        'email' => $email,
                        'website' => $website,
                        'lat' => $lat,
                        'lng' => $lng,
                        'total_capacity' => $totalCapacity,
                        'active' => ($status === 'active'),
                    ]
                );

                if ($inst->wasRecentlyCreated) {
                    $countInserted++;
                } else {
                    $countUpdated++;
                }

                $countProcessed++;
            }

            fclose($handle);
            DB::commit();

            $this->info("Import finished successfully!");
            $this->info("Total Processed: {$countProcessed}");
            $this->info("Inserted: {$countInserted}");
            $this->info("Updated: {$countUpdated}");

            return 0;

        } catch (\Exception $e) {
            if (isset($handle) && is_resource($handle)) {
                fclose($handle);
            }
            DB::rollBack();
            $this->error("Error importing SQL: " . $e->getMessage());
            return 1;
        }
    }
}
