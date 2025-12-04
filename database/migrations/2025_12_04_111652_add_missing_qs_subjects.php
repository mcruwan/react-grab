<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Subject;
use App\Models\SubjectCategory;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add missing QS Survey subjects: Fashion, Tourism, Other
        
        $artsCategory = SubjectCategory::where('slug', 'arts_humanities')->first();
        $socialCategory = SubjectCategory::where('slug', 'social_sciences_management')->first();
        
        // Add Fashion to Arts & Humanities
        if ($artsCategory && !Subject::where('slug', 'fashion')->exists()) {
            Subject::create([
                'subject_category_id' => $artsCategory->id,
                'slug' => 'fashion',
                'name' => 'Fashion',
                'sort_order' => 99,
                'is_active' => true,
            ]);
        }
        
        // Add Tourism to Social Sciences & Management
        if ($socialCategory && !Subject::where('slug', 'tourism')->exists()) {
            Subject::create([
                'subject_category_id' => $socialCategory->id,
                'slug' => 'tourism',
                'name' => 'Tourism',
                'sort_order' => 98,
                'is_active' => true,
            ]);
        }
        
        // Add Other to Social Sciences & Management
        if ($socialCategory && !Subject::where('slug', 'other')->exists()) {
            Subject::create([
                'subject_category_id' => $socialCategory->id,
                'slug' => 'other',
                'name' => 'Other',
                'sort_order' => 100,
                'is_active' => true,
            ]);
        }
        
        // Clear options cache
        \App\Services\OptionsService::clearCache();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Subject::whereIn('slug', ['fashion', 'tourism', 'other'])->forceDelete();
        \App\Services\OptionsService::clearCache();
    }
};
