<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Services\OptionsService;

class SettingsController extends Controller
{
    /**
     * Model mapping for option types
     */
    private $optionModels = [
        'titles' => \App\Models\Title::class,
        'genders' => \App\Models\Gender::class,
        'academic-ranks' => \App\Models\AcademicRank::class,
        'regions' => \App\Models\Region::class,
        'countries' => \App\Models\Country::class,
        'subject-categories' => \App\Models\SubjectCategory::class,
        'subjects' => \App\Models\Subject::class,
        'job-classifications' => \App\Models\JobClassification::class,
        'social-engagement-options' => \App\Models\SocialEngagementOption::class,
        'academic-statuses' => \App\Models\AcademicStatus::class,
        'consent-statuses' => \App\Models\ConsentStatus::class,
        'university-types' => \App\Models\UniversityType::class,
        'university-statuses' => \App\Models\UniversityStatus::class,
        'research-output-levels' => \App\Models\ResearchOutputLevel::class,
        'email-statuses' => \App\Models\EmailStatus::class,
        'languages' => \App\Models\Language::class,
    ];

    /**
     * Display labels for option types
     */
    private $optionLabels = [
        'titles' => 'Titles',
        'genders' => 'Genders',
        'academic-ranks' => 'Academic Ranks',
        'regions' => 'Regions',
        'countries' => 'Countries',
        'subject-categories' => 'Subject Categories',
        'subjects' => 'Subjects',
        'job-classifications' => 'Job Classifications',
        'social-engagement-options' => 'Social Engagement Options',
        'academic-statuses' => 'Academic Statuses',
        'consent-statuses' => 'Consent Statuses',
        'university-types' => 'University Types',
        'university-statuses' => 'University Statuses',
        'research-output-levels' => 'Research Output Levels',
        'email-statuses' => 'Email Statuses',
        'languages' => 'Languages',
    ];

    /**
     * Show settings dashboard
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * Show dropdown data management page
     */
    public function dropdownData()
    {
        return view('settings.dropdown-data');
    }

    /**
     * List all options of a specific type
     */
    public function listOptions($type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $label = $this->optionLabels[$type];
        
        $options = $modelClass::withTrashed()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(50);

        // Check if this model has parent-child relationship (for regions/subjects)
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = $modelClass::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.index', compact('options', 'type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Show form to create a new option
     */
    public function createOption($type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $label = $this->optionLabels[$type];
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.create', compact('type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Store a new option
     */
    public function storeOption(Request $request, $type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        
        $validationRules = [
            'name' => 'required|string|max:255|unique:' . (new $modelClass)->getTable() . ',name',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];

        // Add parent_id validation for hierarchical models
        if ($type === 'regions') {
            $validationRules['parent_id'] = 'nullable|exists:regions,id';
        } elseif ($type === 'subjects') {
            $validationRules['subject_category_id'] = 'nullable|exists:subject_categories,id';
            $validationRules['display_name'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($validationRules);
        $validated['is_active'] = $request->has('is_active');

        $modelClass::create($validated);

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' created successfully');
    }

    /**
     * Show form to edit an option
     */
    public function editOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        $label = $this->optionLabels[$type];
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.edit', compact('option', 'type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Update an option
     */
    public function updateOption(Request $request, $type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        
        $validationRules = [
            'name' => 'required|string|max:255|unique:' . $option->getTable() . ',name,' . $id,
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];

        // Add parent_id validation for hierarchical models
        if ($type === 'regions') {
            $validationRules['parent_id'] = 'nullable|exists:regions,id';
        } elseif ($type === 'subjects') {
            $validationRules['subject_category_id'] = 'nullable|exists:subject_categories,id';
            $validationRules['display_name'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($validationRules);
        $validated['is_active'] = $request->has('is_active');

        $option->update($validated);

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' updated successfully');
    }

    /**
     * Delete (soft delete) an option
     */
    public function destroyOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::findOrFail($id);
        
        $option->delete();

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' deleted successfully');
    }

    /**
     * Restore a soft-deleted option
     */
    public function restoreOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        
        $option->restore();

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' restored successfully');
    }
}
