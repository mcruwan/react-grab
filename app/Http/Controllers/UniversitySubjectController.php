<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectCategory;
use App\Models\University;
use App\Services\UniversitySubjectTaggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class UniversitySubjectController extends Controller
{
    protected UniversitySubjectTaggerService $taggerService;

    public function __construct(UniversitySubjectTaggerService $taggerService)
    {
        $this->taggerService = $taggerService;
    }

    /**
     * Display listing of universities with their tagging status.
     */
    public function index(Request $request)
    {
        $query = University::with(['subjects' => function ($q) {
            $q->orderBy('name');
        }])->withCount('subjects');

        // Filter by tagging status
        if ($request->filled('status')) {
            if ($request->status === 'tagged') {
                $query->has('subjects');
            } elseif ($request->status === 'untagged') {
                $query->doesntHave('subjects');
            }
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->whereHas('subjects', function ($q) use ($request) {
                $q->where('subjects.id', $request->subject_id);
            });
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Sorting
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        
        if ($sortField === 'subjects_count') {
            $query->orderBy('subjects_count', $sortDirection);
        } else {
            $query->orderBy($sortField, $sortDirection);
        }

        $universities = $query->paginate(25)->withQueryString();

        // Get statistics
        $stats = $this->taggerService->getStatistics();

        // Get filter options
        $countries = University::distinct()->whereNotNull('country')
            ->orderBy('country')
            ->pluck('country');

        $subjects = Subject::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view('settings.university-subjects.index', compact(
            'universities',
            'stats',
            'countries',
            'subjects'
        ));
    }

    /**
     * Show the tagging interface for a specific university.
     */
    public function show(University $university)
    {
        $university->load(['subjects' => function ($q) {
            $q->orderBy('name');
        }]);

        // Get all subject categories with their subjects
        $subjectCategories = SubjectCategory::where('is_active', true)
            ->with(['subjects' => function ($q) {
                $q->where('is_active', true)->orderBy('name');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Get current tag IDs for the form
        $currentTagIds = $university->subjects->pluck('id')->toArray();

        return view('settings.university-subjects.show', compact(
            'university',
            'subjectCategories',
            'currentTagIds'
        ));
    }

    /**
     * Get AI suggestions for a university.
     */
    public function suggestAi(Request $request, University $university)
    {
        try {
            $modelId = $request->input('model_id');
            $suggestions = $this->taggerService->suggestSubjects($university, $modelId);

            return response()->json([
                'success' => true,
                'suggestions' => $suggestions,
                'prompt' => $this->taggerService->getLastPrompt(),
                'model' => $this->taggerService->getLastModelId(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store/update subject tags for a university.
     */
    public function store(Request $request, University $university)
    {
        $validated = $request->validate([
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
            'strengths' => 'nullable|array',
            'strengths.*' => 'in:strong,moderate,weak',
            'source' => 'nullable|in:manual,ai_suggested,parsed,qs_import',
        ]);

        $subjectIds = $validated['subject_ids'] ?? [];
        $strengths = $validated['strengths'] ?? [];
        $source = $validated['source'] ?? 'manual';

        // Build sync data with pivot attributes
        $syncData = [];
        foreach ($subjectIds as $subjectId) {
            $syncData[$subjectId] = [
                'strength' => $strengths[$subjectId] ?? 'strong',
                'source' => $source,
                'confidence' => $source === 'manual' ? 1.0 : null,
            ];
        }

        // Sync the subjects
        $university->subjects()->sync($syncData);

        // Clear any relevant caches
        Cache::forget('university_' . $university->id . '_subjects');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subject tags updated successfully.',
                'count' => count($subjectIds),
            ]);
        }

        return redirect()
            ->route('settings.university-subjects.show', $university)
            ->with('success', 'Subject tags updated successfully. ' . count($subjectIds) . ' subjects tagged.');
    }

    /**
     * Apply AI suggestions to a university.
     */
    public function applySuggestions(Request $request, University $university)
    {
        $validated = $request->validate([
            'suggestions' => 'required|array',
            'suggestions.*.subject_id' => 'required|exists:subjects,id',
            'suggestions.*.strength' => 'required|in:strong,moderate,weak',
            'suggestions.*.confidence' => 'nullable|numeric|min:0|max:1',
        ]);

        $count = $this->taggerService->tagUniversity(
            $university,
            $validated['suggestions'],
            'ai_suggested'
        );

        return response()->json([
            'success' => true,
            'message' => "Applied {$count} AI suggestions.",
            'count' => $count,
        ]);
    }

    /**
     * Batch tag multiple universities with AI.
     */
    public function batchTag(Request $request)
    {
        $validated = $request->validate([
            'university_ids' => 'required|array|min:1|max:50',
            'university_ids.*' => 'exists:universities,id',
            'model_id' => 'nullable|string',
            'skip_tagged' => 'nullable|boolean',
        ]);

        $universities = University::whereIn('id', $validated['university_ids'])->get();
        $modelId = $validated['model_id'] ?? null;

        $results = $this->taggerService->batchTagUniversities($universities, $modelId);

        return response()->json([
            'success' => true,
            'results' => $results,
        ]);
    }

    /**
     * Parse existing subject_strengths field for a university.
     */
    public function parseStrengths(Request $request, University $university)
    {
        $matches = $this->taggerService->parseExistingStrengths($university);

        return response()->json([
            'success' => true,
            'matches' => $matches,
            'original_text' => $university->subject_strengths,
        ]);
    }

    /**
     * Bulk parse subject_strengths for multiple universities.
     */
    public function bulkParseStrengths(Request $request)
    {
        $validated = $request->validate([
            'university_ids' => 'nullable|array',
            'apply' => 'nullable|boolean',
        ]);

        // Get universities with subject_strengths but no tags
        $query = University::whereNotNull('subject_strengths')
            ->where('subject_strengths', '!=', '')
            ->doesntHave('subjects');

        if (!empty($validated['university_ids'])) {
            $query->whereIn('id', $validated['university_ids']);
        }

        $universities = $query->take(100)->get();

        $results = [
            'total' => $universities->count(),
            'parsed' => 0,
            'applied' => 0,
            'details' => [],
        ];

        foreach ($universities as $university) {
            $matches = $this->taggerService->parseExistingStrengths($university);
            
            $results['details'][] = [
                'university_id' => $university->id,
                'name' => $university->name,
                'original' => $university->subject_strengths,
                'matches' => $matches,
                'match_count' => count($matches),
            ];

            if (!empty($matches)) {
                $results['parsed']++;

                // Apply if requested
                if ($validated['apply'] ?? false) {
                    $this->taggerService->tagUniversity($university, $matches, 'parsed');
                    $results['applied']++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'results' => $results,
        ]);
    }

    /**
     * Get statistics for the dashboard.
     */
    public function statistics()
    {
        $stats = $this->taggerService->getStatistics();

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    /**
     * Remove a specific subject tag from a university.
     */
    public function removeTag(Request $request, University $university, Subject $subject)
    {
        $university->subjects()->detach($subject->id);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Subject tag removed.',
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Subject tag removed successfully.');
    }
}
