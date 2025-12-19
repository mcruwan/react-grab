<?php

namespace App\Console\Commands;

use App\Models\University;
use Illuminate\Console\Command;

class FixUniversityCountryCodes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'universities:fix-country-codes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Convert country names to country codes for all universities in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to fix university country codes...');
        
        $countries = config('academic_options.countries');
        $universities = University::all();
        
        $fixed = 0;
        $skipped = 0;
        $notFound = [];
        
        foreach ($universities as $university) {
            $currentCountry = $university->country;
            
            // Skip if empty
            if (empty($currentCountry)) {
                $skipped++;
                continue;
            }
            
            // Check if it's already a valid country code
            $upperCountry = strtoupper($currentCountry);
            if (isset($countries[$upperCountry]) && strlen($currentCountry) === 2) {
                $skipped++;
                continue;
            }
            
            // Try to find the country code by name
            $normalizedCountryName = strtolower($currentCountry);
            $foundCode = null;
            
            // Exact match
            foreach ($countries as $code => $name) {
                if (strtolower($name) === $normalizedCountryName) {
                    $foundCode = $code;
                    break;
                }
            }
            
            // Try with spaces removed for cases like "Vietnam" vs "Viet Nam"
            if (!$foundCode) {
                $normalizedNoSpaces = str_replace(' ', '', $normalizedCountryName);
                foreach ($countries as $code => $name) {
                    $nameNoSpaces = str_replace(' ', '', strtolower($name));
                    if ($normalizedNoSpaces === $nameNoSpaces) {
                        $foundCode = $code;
                        break;
                    }
                }
            }
            
            // Partial match if exact match not found
            if (!$foundCode) {
                foreach ($countries as $code => $name) {
                    $normalizedName = strtolower($name);
                    if (strpos($normalizedName, $normalizedCountryName) !== false || 
                        strpos($normalizedCountryName, $normalizedName) !== false) {
                        $foundCode = $code;
                        break;
                    }
                }
            }
            
            if ($foundCode) {
                $university->country = $foundCode;
                $university->save();
                $this->line("✓ Fixed: {$university->name} - '{$currentCountry}' → '{$foundCode}'");
                $fixed++;
            } else {
                $notFound[] = [
                    'id' => $university->id,
                    'name' => $university->name,
                    'country' => $currentCountry,
                ];
                $this->warn("✗ Not found: {$university->name} - '{$currentCountry}'");
            }
        }
        
        // Summary
        $this->newLine();
        $this->info("=== Summary ===");
        $this->info("Total universities: " . $universities->count());
        $this->info("Fixed: {$fixed}");
        $this->info("Skipped (already correct): {$skipped}");
        $this->warn("Not found: " . count($notFound));
        
        if (count($notFound) > 0) {
            $this->newLine();
            $this->warn("Universities with unmapped country names:");
            $this->table(
                ['ID', 'University Name', 'Country Value'],
                array_map(function($item) {
                    return [$item['id'], $item['name'], $item['country']];
                }, $notFound)
            );
        }
        
        return Command::SUCCESS;
    }
}
