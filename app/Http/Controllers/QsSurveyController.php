<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\QsSurvey;
use App\Models\QsSurveyParticipation;
use App\Models\University;
use Illuminate\Http\Request;

class QsSurveyController extends Controller
{
    /**
     * Display a listing of QS surveys.
     */
    public function index()
    {
        $surveys = QsSurvey::withCount(['participations', 'participations as completed_count' => function ($query) {
            $query->where('status', 'completed');
        }])
        ->orderBy('year', 'desc')
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('qs-surveys.index', compact('surveys'));
    }

    /**
     * Show the form for creating a new QS survey.
     */
    public function create()
    {
        return view('qs-surveys.create');
    }

    /**
     * Store a newly created QS survey.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:academic,employer',
            'year' => 'required|integer|min:2020|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,closed',
            'description' => 'nullable|string',
        ]);

        $survey = QsSurvey::create($validated);

        return redirect()->route('qs-surveys.index')
            ->with('success', 'Survey created successfully.');
    }

    /**
     * Display the specified QS survey.
     */
    public function show(QsSurvey $qsSurvey)
    {
        $qsSurvey->load(['participations.participant']);
        
        return view('qs-surveys.show', compact('qsSurvey'));
    }

    /**
     * Show the form for editing the specified QS survey.
     */
    public function edit(QsSurvey $qsSurvey)
    {
        return view('qs-surveys.edit', compact('qsSurvey'));
    }

    /**
     * Update the specified QS survey.
     */
    public function update(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:academic,employer',
            'year' => 'required|integer|min:2020|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:draft,active,closed',
            'description' => 'nullable|string',
        ]);

        $qsSurvey->update($validated);

        return redirect()->route('qs-surveys.index')
            ->with('success', 'Survey updated successfully.');
    }

    /**
     * Remove the specified QS survey.
     */
    public function destroy(QsSurvey $qsSurvey)
    {
        $qsSurvey->delete();

        return redirect()->route('qs-surveys.index')
            ->with('success', 'Survey deleted successfully.');
    }

    // =========================================================================
    // PARTICIPANT MANAGEMENT
    // =========================================================================

    /**
     * Display list of participants for a survey.
     */
    public function participants(QsSurvey $qsSurvey)
    {
        $participations = $qsSurvey->participations()
            ->with('participant')
            ->orderBy('status')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('qs-surveys.participants.index', compact('qsSurvey', 'participations'));
    }

    /**
     * Show form to add participants.
     */
    public function addParticipantsForm(QsSurvey $qsSurvey)
    {
        // Get academics not yet in this survey
        $existingIds = $qsSurvey->participations()
            ->where('participant_type', Academic::class)
            ->pluck('participant_id')
            ->toArray();

        $availableAcademics = Academic::whereNotIn('id', $existingIds)
            ->with('university')
            ->orderBy('family_name')
            ->orderBy('given_name')
            ->get();

        // Get universities for filter dropdown (only those that have academics)
        $universities = University::whereHas('academics', function ($query) use ($existingIds) {
            $query->whereNotIn('id', $existingIds);
        })->orderBy('name')->get(['id', 'name']);

        // Prepare academics data for JavaScript filtering
        $academicsForJs = $availableAcademics->map(function ($a) {
            return [
                'id' => $a->id,
                'name' => $a->given_name . ' ' . $a->family_name,
                'email' => $a->primary_email,
                'university_id' => $a->university_id,
                'country' => $a->country,
                'subjects' => $a->broad_subject_categories ?? [],
                'rank' => $a->academic_rank,
                'region' => $a->regional_knowledge_main,
                'h_index' => $a->h_index,
                'publications' => $a->publications_count,
                'years' => $a->years_in_academia,
            ];
        })->values();

        return view('qs-surveys.participants.add', compact('qsSurvey', 'availableAcademics', 'universities', 'academicsForJs'));
    }

    /**
     * Store new participants for a survey.
     */
    public function storeParticipants(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'academic_ids' => 'required|array|min:1',
            'academic_ids.*' => 'exists:academics,id',
            'unique_survey_url' => 'nullable|array',
            'unique_survey_url.*' => 'nullable|url',
        ]);

        $count = 0;
        foreach ($validated['academic_ids'] as $academicId) {
            // Check if already exists
            $exists = QsSurveyParticipation::where([
                'qs_survey_id' => $qsSurvey->id,
                'participant_type' => Academic::class,
                'participant_id' => $academicId,
            ])->exists();

            if (!$exists) {
                QsSurveyParticipation::create([
                    'qs_survey_id' => $qsSurvey->id,
                    'participant_type' => Academic::class,
                    'participant_id' => $academicId,
                    'unique_survey_url' => $validated['unique_survey_url'][$academicId] ?? null,
                    'status' => 'pending',
                    'current_page' => 1,
                ]);
                $count++;
            }
        }

        return redirect()->route('qs-surveys.show', $qsSurvey)
            ->with('success', "{$count} participant(s) added successfully.");
    }

    /**
     * Remove a participant from a survey.
     */
    public function removeParticipant(QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        $participation->delete();

        return redirect()->back()->with('success', 'Participant removed successfully.');
    }

    /**
     * Update participant status.
     */
    public function updateParticipantStatus(Request $request, QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $participation->update(['status' => $validated['status']]);

        if ($validated['status'] === 'completed' && !$participation->completed_at) {
            $participation->update(['completed_at' => now()]);
        }

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    // =========================================================================
    // ACADEMIC SURVEY WIZARD
    // =========================================================================

    /**
     * Start the academic survey wizard for a specific academic.
     */
    public function startAcademicSurvey(Academic $academic)
    {
        // Get active academic survey or create participation
        $activeSurvey = QsSurvey::academic()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->back()->with('error', 'No active QS Academic Survey available.');
        }

        // Get or create participation
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ], [
            'status' => 'pending',
            'current_page' => 1,
        ]);

        // Start the participation if pending
        if ($participation->isPending()) {
            $participation->start();
        }

        // Redirect to the current page
        return redirect()->route('qs-surveys.academic.page', [
            'academic' => $academic,
            'page' => $participation->current_page,
        ]);
    }

    /**
     * Show a specific page of the academic survey wizard.
     */
    public function academicWizardPage(Academic $academic, int $page)
    {
        // Validate page number
        $page = max(1, min($page, QsSurveyParticipation::ACADEMIC_TOTAL_PAGES));

        // Load academic with relationships
        $academic->load(['university', 'emails']);

        // Get active survey and participation
        $activeSurvey = QsSurvey::academic()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->route('academics.show', $academic)
                ->with('error', 'No active QS Academic Survey available.');
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ])->first();

        if (!$participation) {
            return redirect()->route('qs-surveys.academic.start', $academic);
        }

        // Update current page
        $participation->goToPage($page);

        // Prepare page-specific data
        $pageData = $this->getPageData($academic, $page);

        return view("qs-surveys.academic-wizard.page{$page}", [
            'academic' => $academic,
            'participation' => $participation,
            'survey' => $activeSurvey,
            'currentPage' => $page,
            'totalPages' => QsSurveyParticipation::ACADEMIC_TOTAL_PAGES,
            'pageData' => $pageData,
        ]);
    }

    /**
     * Mark the academic survey as completed.
     */
    public function completeAcademicSurvey(Academic $academic)
    {
        $activeSurvey = QsSurvey::academic()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->route('academics.show', $academic)
                ->with('error', 'No active QS Academic Survey available.');
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ])->first();

        if ($participation) {
            $participation->complete();
        }

        return redirect()->route('academics.show', $academic)
            ->with('success', 'QS Survey marked as completed!');
    }

    /**
     * Get page-specific data for the wizard.
     */
    protected function getPageData(Academic $academic, int $page): array
    {
        switch ($page) {
            case 1:
                return $this->getPage1Data($academic);
            case 2:
                return $this->getPage2Data($academic);
            case 3:
                return $this->getPage3Data($academic);
            case 4:
            case 5:
                return $this->getPage4_5Data($academic);
            case 6:
            case 7:
                return $this->getPage6_7Data($academic);
            case 8:
                return $this->getPage8Data($academic);
            case 9:
                return $this->getPage9Data($academic);
            case 10:
                return $this->getPage10Data($academic);
            default:
                return [];
        }
    }

    /**
     * Page 1: Personal Details
     */
    protected function getPage1Data(Academic $academic): array
    {
        return [
            'fields' => [
                'given_name' => [
                    'label' => 'Given Name',
                    'value' => $academic->given_name,
                    'required' => true,
                ],
                'family_name' => [
                    'label' => 'Family Name',
                    'value' => $academic->family_name,
                    'required' => true,
                ],
                'email' => [
                    'label' => 'Email Address',
                    'value' => $academic->primary_email,
                    'required' => true,
                ],
                'department' => [
                    'label' => 'Department',
                    'value' => $academic->department,
                    'required' => false,
                ],
                'job_title' => [
                    'label' => 'Job Title',
                    'value' => $academic->job_title,
                    'required' => false,
                ],
                'orcid_id' => [
                    'label' => 'ORCID iD',
                    'value' => $academic->orcid_id,
                    'required' => false,
                ],
                'gender' => [
                    'label' => 'Gender',
                    'value' => config('academic_options.genders')[$academic->gender] ?? $academic->gender,
                    'required' => false,
                ],
                'job_classification' => [
                    'label' => 'Job Classification',
                    'value' => config('academic_options.job_classifications')[$academic->job_classification] ?? $academic->job_classification,
                    'required' => true,
                ],
                'expertise_region' => [
                    'label' => 'Country/Territory',
                    'value' => config('academic_options.expertise_regions')[$academic->expertise_region] ?? $academic->expertise_region,
                    'required' => true,
                ],
                'state_province' => [
                    'label' => $academic->expertise_region === 'US' ? 'State/Territory' : ($academic->expertise_region === 'CN' ? 'Province' : 'State/Province'),
                    'value' => $this->getStateProvinceLabel($academic),
                    'required' => in_array($academic->expertise_region, ['US', 'CN']),
                    'show' => in_array($academic->expertise_region, ['US', 'CN']),
                ],
                'university' => [
                    'label' => 'Your Institution',
                    'value' => $academic->university?->name,
                    'required' => true,
                ],
                'years_in_academia' => [
                    'label' => 'Number of years in academia',
                    'value' => $academic->years_in_academia,
                    'required' => true,
                ],
            ],
        ];
    }

    /**
     * Page 2: Knowledge Specification
     */
    protected function getPage2Data(Academic $academic): array
    {
        $mainRegion = config('academic_options.regional_knowledge_main')[$academic->regional_knowledge_main] ?? $academic->regional_knowledge_main;
        $subRegion = null;
        
        if ($academic->regional_knowledge_sub && $academic->regional_knowledge_main) {
            $subRegions = config("academic_options.regional_knowledge_sub.{$academic->regional_knowledge_main}") ?? [];
            $subRegion = $subRegions[$academic->regional_knowledge_sub] ?? $academic->regional_knowledge_sub;
        }

        $broadCategories = [];
        if (is_array($academic->broad_subject_categories)) {
            foreach ($academic->broad_subject_categories as $cat) {
                $broadCategories[] = config('academic_options.broad_subject_categories')[$cat] ?? $cat;
            }
        }

        return [
            'fields' => [
                'regional_knowledge' => [
                    'label' => 'Regional Knowledge',
                    'value' => $mainRegion . ($subRegion ? " > {$subRegion}" : ''),
                    'required' => true,
                ],
                'broad_subject_categories' => [
                    'label' => 'Broad Subject Categories',
                    'value' => implode(', ', $broadCategories),
                    'items' => $broadCategories,
                    'required' => true,
                ],
            ],
        ];
    }

    /**
     * Page 3: Specific Subjects
     */
    protected function getPage3Data(Academic $academic): array
    {
        $subjects = [];
        $subSpecs = [];

        if ($academic->specific_subject_1) {
            $subjects[] = config('academic_options.specific_subjects')[$academic->specific_subject_1] ?? $academic->specific_subject_1;
            
            // Get sub-specializations for this subject
            if (is_array($academic->subject_sub_specializations) && isset($academic->subject_sub_specializations[$academic->specific_subject_1])) {
                $specLabels = [];
                foreach ($academic->subject_sub_specializations[$academic->specific_subject_1] as $spec) {
                    $specLabels[] = config("academic_options.subject_sub_specializations.{$academic->specific_subject_1}.{$spec}") ?? $spec;
                }
                $subSpecs[$academic->specific_subject_1] = $specLabels;
            }
        }

        if ($academic->specific_subject_2) {
            $subjects[] = config('academic_options.specific_subjects')[$academic->specific_subject_2] ?? $academic->specific_subject_2;
            
            if (is_array($academic->subject_sub_specializations) && isset($academic->subject_sub_specializations[$academic->specific_subject_2])) {
                $specLabels = [];
                foreach ($academic->subject_sub_specializations[$academic->specific_subject_2] as $spec) {
                    $specLabels[] = config("academic_options.subject_sub_specializations.{$academic->specific_subject_2}.{$spec}") ?? $spec;
                }
                $subSpecs[$academic->specific_subject_2] = $specLabels;
            }
        }

        return [
            'fields' => [
                'specific_subjects' => [
                    'label' => 'Specific Subjects',
                    'value' => implode(', ', $subjects),
                    'items' => $subjects,
                    'required' => true,
                ],
            ],
            'sub_specializations' => $subSpecs,
        ];
    }

    /**
     * Pages 4-5: University Voting (Broad Categories)
     */
    protected function getPage4_5Data(Academic $academic): array
    {
        $broadCategories = [];
        if (is_array($academic->broad_subject_categories)) {
            foreach ($academic->broad_subject_categories as $cat) {
                $broadCategories[$cat] = config('academic_options.broad_subject_categories')[$cat] ?? $cat;
            }
        }

        return [
            'instructions' => [
                'domestic' => 'Up to 10 domestic institutions',
                'international' => 'Up to 30 international institutions',
                'other' => 'Other commended institutions (free text)',
            ],
            'broad_categories' => $broadCategories,
            'country' => config('academic_options.expertise_regions')[$academic->expertise_region] ?? $academic->expertise_region,
        ];
    }

    /**
     * Pages 6-7: Specific Subject Voting
     */
    protected function getPage6_7Data(Academic $academic): array
    {
        $subjects = [];
        if ($academic->specific_subject_1) {
            $subjects[$academic->specific_subject_1] = config('academic_options.specific_subjects')[$academic->specific_subject_1] ?? $academic->specific_subject_1;
        }
        if ($academic->specific_subject_2) {
            $subjects[$academic->specific_subject_2] = config('academic_options.specific_subjects')[$academic->specific_subject_2] ?? $academic->specific_subject_2;
        }

        return [
            'instructions' => 'Up to 10 institutions per subject',
            'specific_subjects' => $subjects,
        ];
    }

    /**
     * Page 8: Business Schools (Conditional)
     */
    protected function getPage8Data(Academic $academic): array
    {
        // Check if business-related subjects are selected
        $businessSubjects = ['business_management_studies', 'accounting_finance', 'marketing'];
        $hasBusinessSubject = in_array($academic->specific_subject_1, $businessSubjects) 
            || in_array($academic->specific_subject_2, $businessSubjects);

        return [
            'show_business_schools' => $hasBusinessSubject,
            'instructions' => 'Up to 10 business schools',
        ];
    }

    /**
     * Page 9: Social Engagement
     */
    protected function getPage9Data(Academic $academic): array
    {
        return [
            'statements' => [
                'climate' => 'My university prioritizes minimizing its climate change impact in its day-to-day operations',
                'disability' => 'My university has specific measures in place to support employees with disability',
                'lgbt' => 'My university is committed to supporting LGBT+ equality',
                'gender' => 'My university is committed to supporting gender equality',
                'ethics' => 'My university acts ethically in its teaching, its research, and its contribution to society',
                'society' => 'My university is committed to making a positive impact on society',
            ],
            'scale' => ['Strongly disagree', 'Disagree', 'Neither agree nor disagree', 'Agree', 'Strongly agree'],
            'university_name' => $academic->university?->name,
        ];
    }

    /**
     * Page 10: Summary & Completion
     */
    protected function getPage10Data(Academic $academic): array
    {
        return [
            'optional_sections' => [
                'student_experience' => 'Your experience as a student',
                'global_flow' => 'Your view on global students\' flow',
                'online_learning' => 'Online learning',
            ],
            'academic' => $academic,
        ];
    }

    /**
     * Get state/province label.
     */
    protected function getStateProvinceLabel(Academic $academic): ?string
    {
        if (!$academic->state_province) {
            return null;
        }

        if ($academic->expertise_region === 'US') {
            return config('academic_options.us_states')[$academic->state_province] ?? $academic->state_province;
        }

        if ($academic->expertise_region === 'CN') {
            return config('academic_options.chinese_provinces')[$academic->state_province] ?? $academic->state_province;
        }

        return $academic->state_province;
    }
}

