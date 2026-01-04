<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Normalize broad_subject_categories field from labels to slugs.
     * Legacy data stored human-readable labels like "Natural Sciences"
     * but the system now uses slugs like "natural_sciences".
     */
    public function up(): void
    {
        // Mapping from old label format to new slug format
        $labelToSlugMap = [
            'Arts & Humanities' => 'arts_humanities',
            'Engineering & Technology' => 'engineering_technology',
            'Life Sciences & Medicine' => 'life_sciences_medicine',
            'Life Science & Medicine' => 'life_sciences_medicine', // Handle typo variant
            'Natural Sciences' => 'natural_sciences',
            'Social Sciences & Management' => 'social_sciences_management',
            'Mathematics & Statistics' => 'natural_sciences', // Map to closest category
        ];

        $totalUpdated = 0;
        
        // Process each academic record
        DB::table('academics')
            ->whereNotNull('broad_subject_categories')
            ->where('broad_subject_categories', '!=', '')
            ->orderBy('id')
            ->chunk(100, function($academics) use ($labelToSlugMap, &$totalUpdated) {
                foreach ($academics as $academic) {
                    $categories = json_decode($academic->broad_subject_categories, true);
                    
                    if (!is_array($categories)) {
                        continue;
                    }
                    
                    $needsUpdate = false;
                    $normalizedCategories = [];
                    
                    foreach ($categories as $category) {
                        if (isset($labelToSlugMap[$category])) {
                            // Convert label to slug
                            $normalizedCategories[] = $labelToSlugMap[$category];
                            $needsUpdate = true;
                        } else {
                            // Keep as-is (already a slug)
                            $normalizedCategories[] = $category;
                        }
                    }
                    
                    if ($needsUpdate) {
                        // Remove duplicates and update
                        $normalizedCategories = array_unique($normalizedCategories);
                        
                        DB::table('academics')
                            ->where('id', $academic->id)
                            ->update([
                                'broad_subject_categories' => json_encode(array_values($normalizedCategories))
                            ]);
                        
                        $totalUpdated++;
                    }
                }
            });

        echo "Normalized broad_subject_categories for {$totalUpdated} academics\n";
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse mapping from slug to label
        $slugToLabelMap = [
            'arts_humanities' => 'Arts & Humanities',
            'engineering_technology' => 'Engineering & Technology',
            'life_sciences_medicine' => 'Life Sciences & Medicine',
            'natural_sciences' => 'Natural Sciences',
            'social_sciences_management' => 'Social Sciences & Management',
        ];

        $totalReverted = 0;
        
        DB::table('academics')
            ->whereNotNull('broad_subject_categories')
            ->where('broad_subject_categories', '!=', '')
            ->orderBy('id')
            ->chunk(100, function($academics) use ($slugToLabelMap, &$totalReverted) {
                foreach ($academics as $academic) {
                    $categories = json_decode($academic->broad_subject_categories, true);
                    
                    if (!is_array($categories)) {
                        continue;
                    }
                    
                    $needsUpdate = false;
                    $revertedCategories = [];
                    
                    foreach ($categories as $category) {
                        if (isset($slugToLabelMap[$category])) {
                            $revertedCategories[] = $slugToLabelMap[$category];
                            $needsUpdate = true;
                        } else {
                            $revertedCategories[] = $category;
                        }
                    }
                    
                    if ($needsUpdate) {
                        DB::table('academics')
                            ->where('id', $academic->id)
                            ->update([
                                'broad_subject_categories' => json_encode(array_values($revertedCategories))
                            ]);
                        
                        $totalReverted++;
                    }
                }
            });

        echo "Reverted broad_subject_categories for {$totalReverted} academics\n";
    }
};
