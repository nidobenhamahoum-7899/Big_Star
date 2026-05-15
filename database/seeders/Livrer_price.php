<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Livrer_price extends Seeder
{
    public function run(): void
    {
        // Check multiple possible locations
        $candidates = [
            database_path('data/tarif_livraison_updated.json'),
            base_path('database/data/tarif_livraison_updated.json'),
            base_path('tarif_livraison_updated.json'),
            storage_path('app/tarif_livraison_updated.json'),
        ];

        $file = null;
        foreach ($candidates as $path) {
            if (is_file($path)) { 
                $file = $path; 
                break; 
            }
        }

        if (!$file) {
            $this->command?->error('❌ JSON file not found!');
            return;
        }

        $this->command?->info('📂 Reading file: ' . $file);
        
        // Read file content
        $content = file_get_contents($file);
        
        // Remove BOM if present
        if (substr($content, 0, 3) == "\xEF\xBB\xBF") {
            $content = substr($content, 3);
        }
        
        // Clean the content - remove any trailing commas before closing brackets
        $content = preg_replace('/,\s*}/', '}', $content);
        $content = preg_replace('/,\s*\]/', ']', $content);
        
        // Try to decode JSON
        $data = json_decode($content, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->command?->error('❌ JSON Error: ' . json_last_error_msg());
            $this->command?->info('File content preview: ' . substr($content, 0, 500));
            
            // Try to fix common JSON issues
            $this->command?->info('Attempting to fix JSON...');
            
            // Remove any invalid control characters
            $content = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $content);
            
            // Try again
            $data = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->command?->error('Still invalid. Please check your JSON file manually.');
                return;
            }
        }

        if (!is_array($data)) {
            $this->command?->error('❌ JSON must be an array of objects');
            return;
        }

        $this->command?->info('📊 Processing ' . count($data) . ' records...');

        $inserted = 0;
        $updated = 0;

        foreach ($data as $index => $row) {
            if (!is_array($row)) {
                $this->command?->warn("⚠️ Skipping row $index: not an array");
                continue;
            }

            // Extract data with case-insensitive keys
            $wilaya = null;
            $tarif = null;
            $stopDesk = null;
            $annule = 0;

            foreach ($row as $key => $value) {
                $keyUpper = strtoupper(trim($key));
                if ($keyUpper === 'WILAYA') {
                    $wilaya = trim((string)$value);
                }
                if ($keyUpper === 'TARIF') {
                    // Handle decimals properly - convert to float then to int if needed
                    if (is_numeric($value)) {
                        $tarif = (int)round($value); // Round decimal to nearest integer
                    } else {
                        $tarif = null;
                    }
                }
                if ($keyUpper === 'STOP_DESK' || $keyUpper === 'STOP DESK' || $keyUpper === 'STOPDESK') {
                    if (is_numeric($value)) {
                        $stopDesk = (int)round($value);
                    } else {
                        $stopDesk = null;
                    }
                }
                if ($keyUpper === 'ANNULE') {
                    if (is_numeric($value)) {
                        $annule = (int)round($value);
                    } else {
                        $annule = 0;
                    }
                }
            }

            if (!$wilaya) {
                $this->command?->warn("⚠️ Skipping row $index: missing WILAYA");
                continue;
            }

            $this->command?->info("Processing: $wilaya - Tarif: $tarif, Stop Desk: $stopDesk, Annule: $annule");

            $payload = [
                'tarif' => $tarif,
                'stop_desk' => $stopDesk,
                'annule' => $annule,
                'nom_entrprise' => 'ZR_EXPRESS',
                'updated_at' => now(),
            ];

            $exists = DB::table('livrisions')->where('wilaya', $wilaya)->exists();

            if ($exists) {
                DB::table('livrisions')->where('wilaya', $wilaya)->update($payload);
                $updated++;
                $this->command?->info("✓ Updated: $wilaya");
            } else {
                DB::table('livrisions')->insert(array_merge($payload, [
                    'wilaya' => $wilaya,
                    'created_at' => now(),
                ]));
                $inserted++;
                $this->command?->info("✓ Inserted: $wilaya");
            }
        }

        $this->command?->info("\n✅ Done! Inserted: $inserted, Updated: $updated");
    }
}