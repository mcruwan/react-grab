<?php

namespace App\Console\Commands;

use App\Models\Academic;
use App\Models\AcademicEmail;
use App\Models\University;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DuplicateAcademics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'academics:duplicate {--count=100 : Total number of academics to create}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Duplicate existing academics to test system capacity (creates 100+ academics by default)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetCount = (int) $this->option('count');
        
        // Get existing academics
        $existingAcademics = Academic::with(['emails', 'university'])->get();
        
        if ($existingAcademics->isEmpty()) {
            $this->error('No existing academics found. Please run the AcademicSeeder first.');
            return Command::FAILURE;
        }

        $currentCount = Academic::count();
        $neededCount = max(0, $targetCount - $currentCount);
        
        if ($neededCount <= 0) {
            $this->info("You already have {$currentCount} academics. Target is {$targetCount}.");
            $this->info('If you want more, increase the --count option.');
            return Command::SUCCESS;
        }

        $this->info("Current academics: {$currentCount}");
        $this->info("Target: {$targetCount}");
        $this->info("Will create: {$neededCount} duplicates");
        $this->newLine();

        // Calculate how many times to duplicate each academic
        $duplicationsPerAcademic = ceil($neededCount / $existingAcademics->count());
        
        $this->withProgressBar($neededCount, function ($bar) use ($existingAcademics, $duplicationsPerAcademic, $neededCount) {
            $created = 0;
            
            foreach ($existingAcademics as $original) {
                if ($created >= $neededCount) {
                    break;
                }
                
                // Create multiple duplicates of this academic
                for ($i = 0; $i < $duplicationsPerAcademic && $created < $neededCount; $i++) {
                    $this->duplicateAcademic($original, $i);
                    $created++;
                    $bar->advance();
                }
            }
        });

        $this->newLine(2);
        $finalCount = Academic::count();
        $this->info("✓ Successfully created duplicates!");
        $this->info("Total academics now: {$finalCount}");
        
        return Command::SUCCESS;
    }

    /**
     * Duplicate an academic with variations
     */
    protected function duplicateAcademic(Academic $original, int $index): void
    {
        DB::transaction(function () use ($original, $index) {
            // Get all universities for random assignment
            $universities = University::all();
            if ($universities->isEmpty()) {
                $universityId = $original->university_id;
            } else {
                $universityId = $universities->random()->id;
            }

            // Create variations to avoid exact duplicates
            $variationSuffix = $index > 0 ? "_{$index}" : '';
            $randomSuffix = '_' . rand(1000, 9999);
            
            // Duplicate the academic with variations
            $newAcademic = Academic::create([
                'given_name' => $original->given_name . $variationSuffix,
                'family_name' => $original->family_name . $randomSuffix,
                'title' => $original->title,
                'gender' => $original->gender,
                'country' => $original->country,
                'expertise_region' => $original->expertise_region,
                'phone_number' => $this->varyPhoneNumber($original->phone_number),
                'preferred_language' => $original->preferred_language,
                'profile_photo' => null, // Don't duplicate profile photos
                'department' => $original->department,
                'job_title' => $original->job_title,
                'job_classification' => $original->job_classification,
                'academic_rank' => $original->academic_rank,
                'location' => $original->location,
                'university_id' => $universityId,
                'years_in_academia' => $this->varyYears($original->years_in_academia),
                'regional_knowledge_main' => $original->regional_knowledge_main,
                'regional_knowledge_sub' => $original->regional_knowledge_sub,
                'broad_subject_categories' => $original->broad_subject_categories,
                'specific_subject_1' => $original->specific_subject_1,
                'specific_subject_2' => $original->specific_subject_2,
                'specialized_in' => $original->specialized_in,
                'research' => $original->research,
                'teaching' => $original->teaching,
                'administration' => $original->administration,
                'other' => $original->other,
                'orcid_id' => null, // Don't duplicate ORCID IDs
                'website_url' => $original->website_url,
                'linkedin_url' => $original->linkedin_url,
                'publications_count' => $this->varyPublications($original->publications_count),
                'h_index' => $this->varyHIndex($original->h_index),
                'status' => $original->status,
                'source_recruitment_method' => $original->source_recruitment_method,
                'consent_status' => $original->consent_status,
                'last_contacted_date' => $original->last_contacted_date,
                'survey_participation_count' => $original->survey_participation_count,
                'influenced_decision' => $original->influenced_decision,
                'social_engagement' => $original->social_engagement,
                'notes' => $original->notes,
            ]);

            // Duplicate emails with variations
            foreach ($original->emails as $originalEmail) {
                $emailParts = explode('@', $originalEmail->email);
                $localPart = $emailParts[0];
                $domain = $emailParts[1] ?? 'example.com';
                
                // Create unique email
                $newEmail = $localPart . $variationSuffix . $randomSuffix . '@' . $domain;
                
                AcademicEmail::create([
                    'academic_id' => $newAcademic->id,
                    'email' => $newEmail,
                    'status' => $originalEmail->status,
                    'verified_at' => $originalEmail->verified_at,
                ]);
            }
        });
    }

    /**
     * Vary phone number slightly
     */
    protected function varyPhoneNumber(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }
        
        // Extract last few digits and vary them
        $digits = preg_replace('/\D/', '', $phone);
        if (strlen($digits) >= 4) {
            $lastFour = substr($digits, -4);
            $newLastFour = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $newDigits = substr($digits, 0, -4) . $newLastFour;
            
            // Try to preserve format
            return preg_replace('/\d{4}$/', $newLastFour, $phone);
        }
        
        return $phone;
    }

    /**
     * Vary years in academia slightly
     */
    protected function varyYears(?int $years): ?int
    {
        if (!$years) {
            return null;
        }
        
        // Vary by ±5 years
        return max(1, $years + rand(-5, 5));
    }

    /**
     * Vary publications count
     */
    protected function varyPublications(?int $count): ?int
    {
        if (!$count) {
            return rand(0, 50);
        }
        
        // Vary by ±20%
        $variation = (int) ($count * 0.2);
        return max(0, $count + rand(-$variation, $variation));
    }

    /**
     * Vary h-index
     */
    protected function varyHIndex(?int $hIndex): ?int
    {
        if (!$hIndex) {
            return rand(0, 30);
        }
        
        // Vary by ±3
        return max(0, $hIndex + rand(-3, 3));
    }
}
