<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\Employer;
use App\Models\EmployerContact;
use App\Models\EmployerContactEmail;
use App\Models\QsSurvey;
use App\Models\QsSurveyParticipation;
use App\Models\University;
use App\Services\SpotlightService;
use App\Services\SurveyResponseLogger;
use App\Services\SurveyActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class QsSurveyController extends Controller
{
    protected SpotlightService $spotlightService;
    protected SurveyResponseLogger $responseLogger;
    protected SurveyActivityLogger $activityLogger;

    public function __construct(
        SpotlightService $spotlightService,
        SurveyResponseLogger $responseLogger,
        SurveyActivityLogger $activityLogger
    ) {
        $this->spotlightService = $spotlightService;
        $this->responseLogger = $responseLogger;
        $this->activityLogger = $activityLogger;
    }
    /**
     * Display a listing of QS surveys.
     */
    public function index()
    {
        $surveys = QsSurvey::withCount([
            'participations', 
            'participations as completed_count' => function ($query) {
                $query->where('status', 'completed');
            },
            'participations as in_progress_count' => function ($query) {
                $query->where('status', 'in_progress');
            },
            'participations as pending_count' => function ($query) {
                $query->where('status', 'pending');
            },
            'participations as with_url_count' => function ($query) {
                $query->whereHas('surveyUrls');
            },
        ])
        ->orderBy('year', 'desc')
        ->orderBy('created_at', 'desc')
        ->get();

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

        // Log survey creation
        $this->activityLogger->logSurveyCreated($survey);

        return redirect()->route('qs-surveys.index')
            ->with('success', 'Survey created successfully.');
    }

    /**
     * Display the specified QS survey.
     */
    public function show(Request $request, QsSurvey $qsSurvey)
    {
        $sessionPrefix = "survey_{$qsSurvey->id}_participation_";
        $filterKeys = ['search', 'yearFilter', 'statusFilter', 'urlFilter', 'countryFilter', 'typeFilter'];

        // Reset filters if requested
        if ($request->has('clear_filters')) {
            foreach ($filterKeys as $filter) {
                $request->session()->forget($sessionPrefix . $filter);
            }
            $request->session()->save();
            return redirect()->route('qs-surveys.show', $qsSurvey);
        }

        // Handle persistent filters in session - only if they are explicitly in the query string
        foreach ($filterKeys as $filter) {
            if ($request->query->has($filter)) {
                $value = $request->query($filter);
                if ($value === 'all' || $value === '' || $value === null) {
                    $request->session()->forget($sessionPrefix . $filter);
                } else {
                    $request->session()->put($sessionPrefix . $filter, $value);
                }
            } elseif ($request->session()->has($sessionPrefix . $filter)) {
                // Inject from session into request query
                $request->query->set($filter, $request->session()->get($sessionPrefix . $filter));
            }
        }
        $request->session()->save();

        // Retrieve values from request (which now contains session values)
        $search = $request->query('search');
        $yearFilter = $request->query('yearFilter', 'all');
        $statusFilter = $request->query('statusFilter', 'all');
        $urlFilter = $request->query('urlFilter', 'all');
        $countryFilter = $request->query('countryFilter', 'all');
        $typeFilter = $request->query('typeFilter', 'all');

        // Build query for participations
        // Eager load relationships that work for both Academic and EmployerContact
        $query = $qsSurvey->participations()
            ->with(['participant', 'surveyUrls']);

        // Type filter (Academic vs Employer)
        if ($typeFilter !== 'all' && !empty($typeFilter)) {
            if ($typeFilter === 'academic') {
                $query->where('participant_type', Academic::class);
            } elseif ($typeFilter === 'employer') {
                $query->where('participant_type', EmployerContact::class);
            }
        }

        // Search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                // Search by participant name (works for both Academic and EmployerContact)
                $q->whereHas('participant', function($subQ) use ($search) {
                    $subQ->where('given_name', 'like', "%{$search}%")
                         ->orWhere('family_name', 'like', "%{$search}%");
                })
                // Search by IP address
                ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Year filter (only applicable for academics with previous participations)
        if ($yearFilter !== 'all' && !empty($yearFilter)) {
            if ($yearFilter === 'current_only') {
                // Only participants from this year's survey (no previous year participations)
                $query->whereHas('participant', function($participantQ) use ($qsSurvey) {
                    $participantQ->whereDoesntHave('participations', function($q) use ($qsSurvey) {
                        $q->whereHas('survey', function($subQ) use ($qsSurvey) {
                            $subQ->where('year', '<', $qsSurvey->year);
                        });
                    });
                });
            } elseif ($yearFilter === 'previous_years') {
                // Only participants with previous year participations
                $query->whereHas('participant', function($participantQ) use ($qsSurvey) {
                    $participantQ->whereHas('participations', function($q) use ($qsSurvey) {
                        $q->whereHas('survey', function($subQ) use ($qsSurvey) {
                            $subQ->where('year', '<', $qsSurvey->year);
                        });
                    });
                });
            }
        }

        // Status filter
        if ($statusFilter !== 'all' && !empty($statusFilter)) {
            $query->where('status', $statusFilter);
        }

        // URL filter
        if ($urlFilter !== 'all' && !empty($urlFilter)) {
            if ($urlFilter === 'with_url') {
                $query->whereHas('surveyUrls');
            } elseif ($urlFilter === 'without_url') {
                $query->whereDoesntHave('surveyUrls');
            }
        }

        // Country filter - handles both Academic (via university) and EmployerContact (direct)
        if ($countryFilter !== 'all' && !empty($countryFilter)) {
            $query->where(function($q) use ($countryFilter) {
                // Academic country (via university)
                $q->where(function($subQ) use ($countryFilter) {
                    $subQ->where('participant_type', Academic::class)
                         ->whereHas('participant', function($participantQ) use ($countryFilter) {
                             $participantQ->whereHas('university', function($uniQ) use ($countryFilter) {
                                 $uniQ->where('country', $countryFilter);
                             });
                         });
                })
                // EmployerContact country (direct field)
                ->orWhere(function($subQ) use ($countryFilter) {
                    $subQ->where('participant_type', EmployerContact::class)
                         ->whereHas('participant', function($contactQ) use ($countryFilter) {
                             $contactQ->where('country', $countryFilter);
                         });
                });
            });
        }

        // Get paginated participations
        $participations = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        // Eager load relationships based on participant type using morphWith
        $participations->load([
            'participant' => function ($morphTo) {
                $morphTo->morphWith([
                    Academic::class => ['university'],
                    EmployerContact::class => ['employer'],
                ]);
            }
        ]);

        // Get academic IDs that have participations in previous years
        $academicIdsWithPreviousYears = QsSurveyParticipation::where('participant_type', Academic::class)
            ->whereHas('survey', function($q) use ($qsSurvey) {
                $q->where('year', '<', $qsSurvey->year);
            })
            ->pluck('participant_id')
            ->unique();

        // Get countries for filter dropdown (from both academics and employer contacts)
        $academicCountries = $qsSurvey->participations()
            ->where('participant_type', Academic::class)
            ->with(['participant' => function($query) {
                $query->with('university');
            }])
            ->get()
            ->map(function($participation) {
                return $participation->participant?->university?->country;
            })
            ->filter();

        $employerCountries = $qsSurvey->participations()
            ->where('participant_type', EmployerContact::class)
            ->with('participant')
            ->get()
            ->pluck('participant.country')
            ->filter();

        $countries = $academicCountries->merge($employerCountries)
            ->unique()
            ->sort()
            ->values();

        return view('qs-surveys.show', compact(
            'qsSurvey',
            'participations',
            'academicIdsWithPreviousYears',
            'countries',
            'search',
            'yearFilter',
            'statusFilter',
            'urlFilter',
            'countryFilter',
            'typeFilter'
        ));
    }

    /**
     * Display survey overview with stats and description.
     */
    public function overview(QsSurvey $qsSurvey)
    {
        $qsSurvey->load(['participations.surveyUrls']);

        // Calculate unique universities participating in this survey (academics only)
        $uniqueUniversitiesCount = Academic::whereHas('qsSurveyParticipations', function($q) use ($qsSurvey) {
            $q->where('qs_survey_id', $qsSurvey->id);
        })
        ->whereNotNull('university_id')
        ->distinct('university_id')
        ->count('university_id');

        // Calculate breakdown by university type (academics only)
        $universityTypeBreakdown = DB::table('qs_survey_participations')
            ->where('qs_survey_id', $qsSurvey->id)
            ->where('participant_type', Academic::class)
            ->join('academics', 'qs_survey_participations.participant_id', '=', 'academics.id')
            ->join('universities', 'academics.university_id', '=', 'universities.id')
            ->select('universities.type', DB::raw('count(distinct universities.id) as count'))
            ->groupBy('universities.type')
            ->get();

        // Calculate participant type breakdown
        $academicCount = $qsSurvey->participations()
            ->where('participant_type', Academic::class)
            ->count();

        $employerCount = $qsSurvey->participations()
            ->where('participant_type', EmployerContact::class)
            ->count();

        // Calculate unique employers participating in this survey
        $uniqueEmployersCount = EmployerContact::whereHas('qsSurveyParticipations', function($q) use ($qsSurvey) {
            $q->where('qs_survey_id', $qsSurvey->id);
        })
        ->whereNotNull('employer_id')
        ->distinct('employer_id')
        ->count('employer_id');

        return view('qs-surveys.overview', compact(
            'qsSurvey',
            'uniqueUniversitiesCount',
            'universityTypeBreakdown',
            'academicCount',
            'employerCount',
            'uniqueEmployersCount'
        ));
    }

    /**
     * Show the Check IP page.
     */
    public function checkIpPage(QsSurvey $qsSurvey)
    {
        $qsSurvey->load(['participations.surveyUrls']);
        
        return view('qs-surveys.check-ip', compact('qsSurvey'));
    }

    /**
     * Show the Add Survey Link page.
     */
    public function addLinkPage(QsSurvey $qsSurvey)
    {
        $qsSurvey->load(['participations.surveyUrls']);
        
        return view('qs-surveys.add-link', compact('qsSurvey'));
    }

    /**
     * Show the form for editing the specified QS survey.
     */
    public function edit(QsSurvey $qsSurvey)
    {
        $qsSurvey->load(['participations.surveyUrls']);
        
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

        // Track changes for logging
        $changes = [];
        foreach ($validated as $key => $value) {
            if ($qsSurvey->$key !== $value) {
                $changes[$key] = ['old' => $qsSurvey->$key, 'new' => $value];
            }
        }

        $qsSurvey->update($validated);

        // Log survey update if there were changes
        if (!empty($changes)) {
            $this->activityLogger->logSurveyUpdated($qsSurvey, $changes);
        }

        return redirect()->route('qs-surveys.index')
            ->with('success', 'Survey updated successfully.');
    }

    /**
     * Remove the specified QS survey.
     */
    public function destroy(Request $request, QsSurvey $qsSurvey)
    {
        // Only user ID 1 can delete surveys
        if (auth()->user()->id !== 1) {
            return redirect()->route('qs-surveys.index')
                ->with('error', 'You do not have permission to delete surveys.');
        }

        // Verify password
        $request->validate([
            'password' => 'required',
        ]);

        if (!Hash::check($request->password, auth()->user()->password)) {
            return redirect()->back()
                ->with('error', 'Incorrect password. Survey deletion cancelled.');
        }

        // Log before deletion
        $this->activityLogger->logSurveyDeleted($qsSurvey);
        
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
            ->with(['participant' => function ($morphTo) {
                $morphTo->morphWith([
                    Academic::class => ['university'],
                    EmployerContact::class => ['employer'],
                ]);
            }])
            ->orderBy('status')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('qs-surveys.participants.index', compact('qsSurvey', 'participations'));
    }

    /**
     * Show form to add participants (dispatcher).
     * Redirects to the appropriate isolated route based on survey type.
     */
    public function addParticipantsForm(QsSurvey $qsSurvey)
    {
        if ($qsSurvey->type === 'employer') {
            return redirect()->route('qs-surveys.participants.add-employers', $qsSurvey);
        }
        return redirect()->route('qs-surveys.participants.add-academics', $qsSurvey);
    }

    /**
     * Store new participants for a survey (dispatcher).
     * Dispatches to the appropriate isolated method based on survey type.
     */
    public function storeParticipants(Request $request, QsSurvey $qsSurvey)
    {
        if ($qsSurvey->type === 'employer') {
            return $this->storeEmployerParticipants($request, $qsSurvey);
        }
        return $this->storeAcademicParticipants($request, $qsSurvey);
    }

    /**
     * Show form to add academic participants (isolated).
     */
    public function addAcademicParticipantsForm(QsSurvey $qsSurvey)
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

        $qsSurvey->load(['participations.surveyUrls']);
        
        return view('qs-surveys.participants.add-academics', compact('qsSurvey', 'availableAcademics', 'universities', 'academicsForJs'));
    }

    /**
     * Store new academic participants for a survey (isolated).
     */
    public function storeAcademicParticipants(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'academic_ids' => 'required|array|min:1',
            'academic_ids.*' => 'exists:academics,id',
            'unique_survey_url' => 'nullable|array',
            'unique_survey_url.*' => 'nullable|url',
        ]);

        $count = 0;
        $addedIds = [];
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
                $addedIds[] = $academicId;
                $count++;
            }
        }

        // Log participants added
        if ($count > 0) {
            $this->activityLogger->logParticipantsAdded($qsSurvey, $count, $addedIds);
        }

        return redirect()->route('qs-surveys.show', $qsSurvey)
            ->with('success', "{$count} academic participant(s) added successfully.");
    }

    /**
     * Show form to add employer contact participants (isolated).
     */
    public function addEmployerParticipantsForm(QsSurvey $qsSurvey)
    {
        // Get employer contacts not yet in this survey
        $existingIds = $qsSurvey->participations()
            ->where('participant_type', EmployerContact::class)
            ->pluck('participant_id')
            ->toArray();

        $availableContacts = EmployerContact::whereNotIn('id', $existingIds)
            ->with('employer')
            ->orderBy('family_name')
            ->orderBy('given_name')
            ->get();

        // Get employers for filter dropdown (only those that have contacts not in survey)
        $employers = Employer::whereHas('contacts', function ($query) use ($existingIds) {
            $query->whereNotIn('id', $existingIds);
        })->orderBy('name')->get(['id', 'name']);

        // Prepare contacts data for JavaScript filtering
        $contactsForJs = $availableContacts->map(function ($c) {
            return [
                'id' => $c->id,
                'name' => $c->given_name . ' ' . $c->family_name,
                'email' => $c->primary_email,
                'employer_id' => $c->employer_id,
                'employer_name' => $c->employer?->name,
                'country' => $c->country,
                'main_industry' => $c->employer?->main_industry,
                'hiring_decision_levels' => $c->hiring_decision_levels ?? [],
                'recruitment_regions' => $c->recruitment_regions ?? [],
            ];
        })->values();

        $qsSurvey->load(['participations.surveyUrls']);
        
        return view('qs-surveys.participants.add-employers', compact('qsSurvey', 'availableContacts', 'employers', 'contactsForJs'));
    }

    /**
     * Store new employer contact participants for a survey (isolated).
     */
    public function storeEmployerParticipants(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'employer_contact_ids' => 'required|array|min:1',
            'employer_contact_ids.*' => 'exists:employer_contacts,id',
        ]);

        $count = 0;
        $addedIds = [];
        foreach ($validated['employer_contact_ids'] as $contactId) {
            // Check if already exists
            $exists = QsSurveyParticipation::where([
                'qs_survey_id' => $qsSurvey->id,
                'participant_type' => EmployerContact::class,
                'participant_id' => $contactId,
            ])->exists();

            if (!$exists) {
                QsSurveyParticipation::create([
                    'qs_survey_id' => $qsSurvey->id,
                    'participant_type' => EmployerContact::class,
                    'participant_id' => $contactId,
                    'status' => 'pending',
                    'current_page' => 1,
                ]);
                $addedIds[] = $contactId;
                $count++;
            }
        }

        // Log participants added
        if ($count > 0) {
            $this->activityLogger->logParticipantsAdded($qsSurvey, $count, $addedIds);
        }

        return redirect()->route('qs-surveys.show', $qsSurvey)
            ->with('success', "{$count} employer contact(s) added successfully.");
    }

    /**
     * Remove a participant from a survey.
     */
    public function removeParticipant(QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        // Log before deletion
        $this->activityLogger->logParticipantRemoved($qsSurvey, $participation);
        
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

        $oldStatus = $participation->status;
        $participation->update(['status' => $validated['status']]);

        if ($validated['status'] === 'completed' && !$participation->completed_at) {
            $participation->update(['completed_at' => now()]);
        }

        // Log status change
        if ($oldStatus !== $validated['status']) {
            $this->activityLogger->logParticipantStatusChanged($qsSurvey, $participation, $oldStatus, $validated['status']);
        }

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    /**
     * Update participant details (URL, notes, received date).
     * This method now handles the legacy single URL field for backwards compatibility.
     */
    public function updateParticipant(Request $request, QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        $validated = $request->validate([
            'unique_survey_url' => 'nullable|url|max:2048',
            'url_received_at' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $participation->update($validated);

        return redirect()->back()->with('success', 'Participant details updated successfully.');
    }

    /**
     * Add a new survey URL to a participation.
     */
    public function addSurveyUrl(Request $request, QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        $validated = $request->validate([
            'url' => 'required|url|max:2048',
            'received_at' => 'nullable|date',
            'status' => 'nullable|in:active,broken,expired,used',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate URL
        $existingUrl = \App\Models\ParticipationSurveyUrl::where('url', $validated['url'])->first();
        if ($existingUrl) {
            $existingParticipation = $existingUrl->participation;
            $existingAcademic = $existingParticipation->participant;
            
            $errorMessage = 'This URL has already been added to:<br><br>';
            $errorMessage .= '<strong>Academic:</strong> ' . $existingAcademic->full_name . '<br>';
            $errorMessage .= '<strong>Email:</strong> ' . $existingAcademic->primary_email . '<br>';
            $errorMessage .= '<strong>University:</strong> ' . ($existingAcademic->university?->name ?? 'N/A') . '<br>';
            $errorMessage .= '<strong>Added on:</strong> ' . ($existingUrl->received_at?->format('M d, Y') ?? 'N/A');
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'url' => [$errorMessage]
                    ]
                ], 422);
            }
            
            return redirect()->back()->withErrors(['url' => $errorMessage])->withInput();
        }

        // Get the next sequence number
        $maxSequence = $participation->surveyUrls()->max('sequence') ?? 0;

        $surveyUrl = $participation->surveyUrls()->create([
            'url' => $validated['url'],
            'received_at' => $validated['received_at'] ?? now()->toDateString(),
            'status' => $validated['status'] ?? 'active',
            'notes' => $validated['notes'],
            'sequence' => $maxSequence + 1,
        ]);

        // Log URL added
        $this->activityLogger->logSurveyUrlAdded($qsSurvey, $participation, $surveyUrl);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Survey URL added successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Survey URL added successfully.');
    }

    /**
     * Update an existing survey URL.
     */
    public function updateSurveyUrl(Request $request, QsSurvey $qsSurvey, QsSurveyParticipation $participation, \App\Models\ParticipationSurveyUrl $surveyUrl)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        if ($surveyUrl->qs_survey_participation_id !== $participation->id) {
            abort(404);
        }

        $validated = $request->validate([
            'url' => 'required|url|max:2048',
            'received_at' => 'nullable|date',
            'status' => 'required|in:active,broken,expired,used',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate URL (excluding current URL)
        $existingUrl = \App\Models\ParticipationSurveyUrl::where('url', $validated['url'])
            ->where('id', '!=', $surveyUrl->id)
            ->first();
            
        if ($existingUrl) {
            $existingParticipation = $existingUrl->participation;
            $existingAcademic = $existingParticipation->participant;
            
            $errorMessage = 'This URL has already been added to:<br><br>';
            $errorMessage .= '<strong>Academic:</strong> ' . $existingAcademic->full_name . '<br>';
            $errorMessage .= '<strong>Email:</strong> ' . $existingAcademic->primary_email . '<br>';
            $errorMessage .= '<strong>University:</strong> ' . ($existingAcademic->university?->name ?? 'N/A') . '<br>';
            $errorMessage .= '<strong>Added on:</strong> ' . ($existingUrl->received_at?->format('M d, Y') ?? 'N/A');
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'url' => [$errorMessage]
                    ]
                ], 422);
            }
            
            return redirect()->back()->withErrors(['url' => $errorMessage])->withInput();
        }

        // Track changes for logging
        $changes = [];
        foreach ($validated as $key => $value) {
            if ($surveyUrl->$key !== $value) {
                $changes[$key] = ['old' => $surveyUrl->$key, 'new' => $value];
            }
        }

        $surveyUrl->update($validated);

        // Log URL update if there were changes
        if (!empty($changes)) {
            $this->activityLogger->logSurveyUrlUpdated($qsSurvey, $participation, $surveyUrl, $changes);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Survey URL updated successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Survey URL updated successfully.');
    }

    /**
     * Delete a survey URL.
     */
    public function deleteSurveyUrl(Request $request, QsSurvey $qsSurvey, QsSurveyParticipation $participation, \App\Models\ParticipationSurveyUrl $surveyUrl)
    {
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            abort(404);
        }

        if ($surveyUrl->qs_survey_participation_id !== $participation->id) {
            abort(404);
        }

        // Log before deletion
        $url = $surveyUrl->url;
        $this->activityLogger->logSurveyUrlDeleted($qsSurvey, $participation, $url);
        
        $surveyUrl->delete();

        return redirect()->back()->with('success', 'Survey URL deleted successfully.');
    }

    // =========================================================================
    // ACADEMIC SURVEY WIZARD
    // =========================================================================

    /**
     * Check if an IP address is already used for a survey.
     */
    public function checkIpAddress(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'ip_address' => 'required|ip',
        ]);

        // Check if this IP is already used for this survey
        $existingParticipation = QsSurveyParticipation::where('qs_survey_id', $qsSurvey->id)
            ->where('ip_address', $validated['ip_address'])
            ->with('participant')
            ->first();

        if ($existingParticipation) {
            $participant = $existingParticipation->participant;
            $participantName = $participant ? ($participant->given_name . ' ' . $participant->family_name) : 'Unknown';
            
            // Log IP check (already used)
            $this->activityLogger->logIpCheckPerformed($qsSurvey, $validated['ip_address'], true, $participantName);
            
            return response()->json([
                'used' => true,
                'message' => "This IP address ({$validated['ip_address']}) has already been used for this survey by: {$participantName}",
                'participant_name' => $participantName,
                'participation_id' => $existingParticipation->id,
            ]);
        }

        // Log IP check (available)
        $this->activityLogger->logIpCheckPerformed($qsSurvey, $validated['ip_address'], false);

        return response()->json([
            'used' => false,
            'message' => 'IP address is available',
        ]);
    }

    /**
     * Start the academic survey wizard for a specific academic with IP tracking.
     */
    public function startAcademicSurveyWithIp(Request $request, Academic $academic)
    {
        $ipAddress = $request->input('ip_address');
        $confirmed = $request->input('confirmed', false);

        // Basic IP validation
        if (!$ipAddress || !filter_var($ipAddress, FILTER_VALIDATE_IP)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid IP address.',
            ], 422);
        }

        // Get active academic survey
        $activeSurvey = QsSurvey::academic()->active()->first();
        
        if (!$activeSurvey) {
            return response()->json([
                'success' => false,
                'message' => 'No active QS Academic Survey available.',
            ], 404);
        }

        // Check if IP is already used by someone else
        $existingWithIp = QsSurveyParticipation::where('qs_survey_id', $activeSurvey->id)
            ->where('ip_address', $ipAddress)
            ->where('participant_id', '!=', $academic->id) // Only check OTHER academics
            ->with('participant')
            ->first();

        // If IP is used by someone else and not confirmed, show warning
        if ($existingWithIp && !$confirmed) {
            $participant = $existingWithIp->participant;
            $participantName = $participant ? ($participant->given_name . ' ' . $participant->family_name) : 'Unknown';
            
            return response()->json([
                'success' => false,
                'warning' => true,
                'message' => "This IP address ({$ipAddress}) has already been used by: {$participantName}",
                'participant_name' => $participantName,
            ]);
        }

        // IP is new OR user confirmed - proceed with survey
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ], [
            'status' => 'pending',
            'current_page' => 1,
        ]);

        // Capture system audit data
        $systemData = $this->captureSystemAuditData($request);
        $systemData['ip_address'] = $ipAddress; // Use provided IP
        
        // Update participation with system audit data
        $participation->update($systemData);

        // Start the participation if pending
        if ($participation->isPending()) {
            $participation->start();
            
            // Log survey started
            $this->activityLogger->logSurveyStarted($activeSurvey, $academic, $ipAddress);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('qs-surveys.academic.page', [
                'academic' => $academic,
                'page' => $participation->current_page,
            ]),
        ]);
    }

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

        // Capture system audit data
        $systemData = $this->captureSystemAuditData(request());
        
        // Get or create participation
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ], array_merge([
            'status' => 'pending',
            'current_page' => 1,
        ], $systemData));

        // If participation already exists, update system data
        if (!$participation->wasRecentlyCreated) {
            $participation->update($systemData);
        }

        // Start the participation if pending
        if ($participation->isPending()) {
            $participation->start();
            
            // Log survey started
            $this->activityLogger->logSurveyStarted($activeSurvey, $academic);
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
        ])->with('surveyUrls')->first();

        if (!$participation) {
            return redirect()->route('qs-surveys.academic.start', $academic);
        }

        // Get pages that should be skipped based on academic's data
        $skipPages = $this->getSkippablePages($academic);

        // Handle navigation direction for conditional page skipping
        $previousPage = $participation->current_page ?? 1;
        $direction = $page >= $previousPage ? 'forward' : 'backward';

        // Log spotlight exposures for subject voting pages when navigating away
        // This handles Pages 7 and 8 (subject voting) spotlight logging
        if ($direction === 'forward' && $previousPage >= 7 && $previousPage <= 8) {
            $this->logSubjectVotingSpotlights($academic, $previousPage);
        }

        // If the requested page should be skipped, redirect to the appropriate next/previous page
        if (in_array($page, $skipPages)) {
            $nextPage = $this->findNextValidPage($page, $skipPages, $direction);
            return redirect()->route('qs-surveys.academic.wizard', [
                'academic' => $academic,
                'page' => $nextPage,
            ]);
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
            'skipPages' => $skipPages,
        ]);
    }

    /**
     * Log spotlight exposures for subject voting pages (Pages 7-8).
     * Called when navigating away from these pages.
     */
    protected function logSubjectVotingSpotlights(Academic $academic, int $page): void
    {
        // Determine session key based on page
        $sessionKey = "page{$page}_subject_spotlights";
        $spotlightData = session($sessionKey, []);

        if (empty($spotlightData)) {
            return;
        }

        $spotlights = collect($spotlightData)->map(function ($data) {
            $spotlight = \App\Models\SpotlightUniversity::find($data['id']);
            if ($spotlight) {
                $spotlight->shown_as = $data['shown_as'];
                return $spotlight;
            }
            return null;
        })->filter();

        if ($spotlights->isNotEmpty()) {
            $this->spotlightService->logSpotlightExposuresForAcademic($spotlights, $academic);
        }

        // Clear from session after logging
        session()->forget($sessionKey);
    }

    /**
     * Get pages that should be skipped based on academic's data.
     * 
     * Conditional pages:
     * - Page 5: Skip if only 1 broad category selected
     * - Page 8: Skip if only 1 specific subject selected
     * - Page 10: Skip if education_level_focus is not 'masters' or 'all'
     */
    protected function getSkippablePages(Academic $academic): array
    {
        $skipPages = [];

        // Page 5: Broad Category Voting #2 - skip if only 1 category
        $broadCategories = $academic->broad_subject_categories ?? [];
        if (!is_array($broadCategories) || count($broadCategories) < 2) {
            $skipPages[] = 5;
        }

        // Page 8: Subject Voting #2 - skip if only 1 subject
        if (!$academic->specific_subject_2) {
            $skipPages[] = 8;
        }

        // Page 10: Business Schools - skip if education level is not 'masters' or 'all'
        if (!in_array($academic->education_level_focus, ['masters', 'all'])) {
            $skipPages[] = 10;
        }

        return $skipPages;
    }

    /**
     * Find the next valid page that should not be skipped.
     */
    protected function findNextValidPage(int $currentPage, array $skipPages, string $direction): int
    {
        $totalPages = QsSurveyParticipation::ACADEMIC_TOTAL_PAGES;
        $step = $direction === 'forward' ? 1 : -1;
        $nextPage = $currentPage + $step;

        while ($nextPage >= 1 && $nextPage <= $totalPages) {
            if (!in_array($nextPage, $skipPages)) {
                return $nextPage;
            }
            $nextPage += $step;
        }

        // If no valid page found, return the closest boundary
        return $direction === 'forward' ? $totalPages : 1;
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
            
            // Log survey completed
            $this->activityLogger->logSurveyCompleted($activeSurvey, $participation);
        }

        return redirect()->route('academics.show', $academic)
            ->with('success', 'QS Survey marked as completed!');
    }

    /**
     * Get page-specific data for the wizard.
     * 
     * Page structure (13 pages):
     * 1: Personal Details (copy-paste)
     * 2: Knowledge Specification (guidance)
     * 3: Specific Subjects (guidance)
     * 4: Broad Category Voting #1 (copy-paste)
     * 5: Broad Category Voting #2 (copy-paste, conditional)
     * 6: Influence Factors (guidance)
     * 7: Subject Voting #1 (copy-paste)
     * 8: Subject Voting #2 (copy-paste, conditional)
     * 9: Education Level Focus (guidance)
     * 10: Business Schools (copy-paste, conditional)
     * 11: Social Engagement (guidance)
     * 12: Contact Preferences (guidance)
     * 13: Survey Complete (summary)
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
                return $this->getPage4Data($academic);
            case 5:
                return $this->getPage5Data($academic);
            case 6:
                return $this->getPage6Data($academic);
            case 7:
                return $this->getPage7Data($academic);
            case 8:
                return $this->getPage8Data($academic);
            case 9:
                return $this->getPage9Data($academic);
            case 10:
                return $this->getPage10Data($academic);
            case 11:
                return $this->getPage11Data($academic);
            case 12:
                return $this->getPage12Data($academic);
            case 13:
                return $this->getPage13Data($academic);
            case 14:
                return $this->getPage14Data($academic);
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
                    'value' => academic_options('genders')[$academic->gender] ?? $academic->gender,
                    'required' => false,
                ],
                'job_classification' => [
                    'label' => 'Job Classification',
                    'value' => academic_options('job_classifications')[$academic->job_classification] ?? $academic->job_classification,
                    'required' => true,
                ],
                'country' => [
                    'label' => 'Country/Territory',
                    'value' => $this->getAcademicCountryLabel($academic),
                    'required' => true,
                ],
                'state_province' => [
                    'label' => $this->getAcademicCountryCode($academic) === 'US' ? 'State/Territory' : ($this->getAcademicCountryCode($academic) === 'CN' ? 'Province' : 'State/Province'),
                    'value' => $this->getStateProvinceLabel($academic),
                    'required' => in_array($this->getAcademicCountryCode($academic), ['US', 'CN']),
                    'show' => in_array($this->getAcademicCountryCode($academic), ['US', 'CN']),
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
        // Default to 'all_regions' if not set (matches edit form default behavior)
        $regionalKnowledgeMain = $academic->regional_knowledge_main ?? 'all_regions';
        $mainRegion = academic_options('regional_knowledge_main')[$regionalKnowledgeMain] ?? 'All regions';
        $subRegion = null;
        
        if ($academic->regional_knowledge_sub && $academic->regional_knowledge_main) {
            $subRegions = config("academic_options.regional_knowledge_sub.{$academic->regional_knowledge_main}") ?? [];
            $subRegion = $subRegions[$academic->regional_knowledge_sub] ?? $academic->regional_knowledge_sub;
        }

        $broadCategories = [];
        if (is_array($academic->broad_subject_categories)) {
            foreach ($academic->broad_subject_categories as $cat) {
                $broadCategories[] = academic_options('broad_subject_categories')[$cat] ?? $cat;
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
     * 
     * Shows selected specific subjects AND all available sub-specializations
     * for subjects that have them (Art & Design, Computer Science, etc.)
     */
    protected function getPage3Data(Academic $academic): array
    {
        $subjects = [];
        $subjectKeys = [];
        $allSubSpecializations = config('academic_options.subject_sub_specializations', []);
        
        // Collect available sub-specializations (all options for copy-paste)
        $availableSubSpecs = [];
        // Collect user's selected sub-specializations
        $selectedSubSpecs = [];
        $userSubSpecs = $academic->subject_sub_specializations ?? [];

        if ($academic->specific_subject_1) {
            $subjectKey = $academic->specific_subject_1;
            $subjectKeys[] = $subjectKey;
            $subjects[] = academic_options('specific_subjects')[$subjectKey] ?? $subjectKey;
            
            // Get ALL available sub-specializations for this subject (for copy-paste guidance)
            if (isset($allSubSpecializations[$subjectKey])) {
                $availableSubSpecs[$subjectKey] = [
                    'subject_label' => academic_options('specific_subjects')[$subjectKey] ?? $subjectKey,
                    'options' => $allSubSpecializations[$subjectKey],
                ];
            }
            
            // Get user's selected sub-specializations for this subject
            if (is_array($userSubSpecs) && isset($userSubSpecs[$subjectKey])) {
                $specLabels = [];
                foreach ($userSubSpecs[$subjectKey] as $spec) {
                    $specLabels[] = $allSubSpecializations[$subjectKey][$spec] ?? $spec;
                }
                $selectedSubSpecs[$subjectKey] = $specLabels;
            }
        }

        if ($academic->specific_subject_2) {
            $subjectKey = $academic->specific_subject_2;
            $subjectKeys[] = $subjectKey;
            $subjects[] = academic_options('specific_subjects')[$subjectKey] ?? $subjectKey;
            
            // Get ALL available sub-specializations for this subject (for copy-paste guidance)
            if (isset($allSubSpecializations[$subjectKey])) {
                $availableSubSpecs[$subjectKey] = [
                    'subject_label' => academic_options('specific_subjects')[$subjectKey] ?? $subjectKey,
                    'options' => $allSubSpecializations[$subjectKey],
                ];
            }
            
            // Get user's selected sub-specializations for this subject
            if (is_array($userSubSpecs) && isset($userSubSpecs[$subjectKey])) {
                $specLabels = [];
                foreach ($userSubSpecs[$subjectKey] as $spec) {
                    $specLabels[] = $allSubSpecializations[$subjectKey][$spec] ?? $spec;
                }
                $selectedSubSpecs[$subjectKey] = $specLabels;
            }
        }

        return [
            'fields' => [
                'specific_subjects' => [
                    'label' => 'Specific Subjects',
                    'value' => implode(', ', $subjects),
                    'items' => $subjects,
                    'keys' => $subjectKeys,
                    'required' => true,
                ],
            ],
            // All available options for subjects that have sub-specializations (for copy-paste)
            'available_sub_specializations' => $availableSubSpecs,
            // User's selected sub-specializations (if any)
            'selected_sub_specializations' => $selectedSubSpecs,
            // Legacy key for backward compatibility
            'sub_specializations' => $selectedSubSpecs,
        ];
    }

    /**
     * Page 4: Broad Category Voting #1
     * Shows universities to nominate for the FIRST broad subject category selected.
     */
    protected function getPage4Data(Academic $academic): array
    {
        $broadCategories = $academic->broad_subject_categories ?? [];
        $categoryIndex = 0; // First category
        
        if (empty($broadCategories) || !isset($broadCategories[$categoryIndex])) {
            return [
                'has_category' => false,
                'message' => 'No broad subject categories selected.',
            ];
        }

        $categoryKey = $broadCategories[$categoryIndex];
        $categoryLabel = academic_options('broad_subject_categories')[$categoryKey] ?? $categoryKey;

        return $this->getBroadCategoryVotingData($academic, $categoryKey, $categoryLabel, $categoryIndex + 1);
    }

    /**
     * Page 5: Broad Category Voting #2 (Conditional)
     * Shows universities to nominate for the SECOND broad subject category selected.
     * This page is skipped if only one category was selected.
     */
    protected function getPage5Data(Academic $academic): array
    {
        $broadCategories = $academic->broad_subject_categories ?? [];
        $categoryIndex = 1; // Second category
        
        if (count($broadCategories) < 2 || !isset($broadCategories[$categoryIndex])) {
            return [
                'has_category' => false,
                'message' => 'Only one broad subject category was selected. This page can be skipped.',
            ];
        }

        $categoryKey = $broadCategories[$categoryIndex];
        $categoryLabel = academic_options('broad_subject_categories')[$categoryKey] ?? $categoryKey;

        return $this->getBroadCategoryVotingData($academic, $categoryKey, $categoryLabel, $categoryIndex + 1);
    }

    /**
     * Helper method for broad category voting data.
     * Provides 10 domestic + 30 international universities to nominate.
     */
    protected function getBroadCategoryVotingData(Academic $academic, string $categoryKey, string $categoryLabel, int $categoryNumber): array
    {
        // Get the academic's country code and full name
        $countryCode = $this->getAcademicCountryCode($academic);
        $countryName = $this->getAcademicCountryLabel($academic);
        
        // Get spotlight universities for this academic (does NOT log exposures yet)
        $activeSurvey = QsSurvey::academic()->active()->first();
        $spotlightData = ['domestic' => collect(), 'international' => collect(), 'spotlight_ids' => [], 'spotlights' => collect()];
        
        if ($activeSurvey) {
            $spotlightData = $this->spotlightService->getSpotlightUniversitiesForAcademic($activeSurvey, $academic);
            
            // Store spotlight models in session for logging on form submission
            session(["page{$categoryNumber}_spotlights" => $spotlightData['spotlights']->map(function($s) {
                return ['id' => $s->id, 'shown_as' => $s->shown_as ?? 'international'];
            })->toArray()]);
        }
        
        $spotlightIds = $spotlightData['spotlight_ids'];
        
        // Get spotlight university names to exclude from regular results (prevent duplicates by name)
        $spotlightNames = $spotlightData['domestic']->pluck('name')
            ->merge($spotlightData['international']->pluck('name'))
            ->unique()
            ->toArray();
        
        // Get domestic universities (same country as academic)
        $domesticSpotlightCount = $spotlightData['domestic']->count();
        $domesticLimit = max(0, 10 - $domesticSpotlightCount);
        
        // Fetch extra to account for duplicates in the database, then deduplicate by name
        $domesticFetchLimit = $domesticLimit * 3; // Fetch 3x to ensure enough unique results
        
        $domesticQuery = University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', $countryCode)
                      ->orWhere('country', $countryName);
            })
            ->where('id', '!=', $academic->university_id);
        
        if (!empty($spotlightIds)) {
            $domesticQuery->whereNotIn('id', $spotlightIds);
        }
        
        // Also exclude spotlight names to prevent name duplicates
        if (!empty($spotlightNames)) {
            $domesticQuery->whereNotIn('name', $spotlightNames);
        }
        
        $regularDomestic = $domesticQuery->inRandomOrder()
            ->take($domesticFetchLimit)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name') // Deduplicate by university name
            ->take($domesticLimit)
            ->values(); // Reset keys
        
        // Get international universities (different country)
        $internationalSpotlightCount = $spotlightData['international']->count();
        $internationalLimit = max(0, 30 - $internationalSpotlightCount);
        
        // Fetch extra to account for duplicates in the database, then deduplicate by name
        $internationalFetchLimit = $internationalLimit * 3;
        
        $internationalQuery = University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', '!=', $countryCode)
                      ->where('country', '!=', $countryName);
            })
            ->where('id', '!=', $academic->university_id);
        
        if (!empty($spotlightIds)) {
            $internationalQuery->whereNotIn('id', $spotlightIds);
        }
        
        // Also exclude spotlight names to prevent name duplicates
        if (!empty($spotlightNames)) {
            $internationalQuery->whereNotIn('name', $spotlightNames);
        }
        
        $regularInternational = $internationalQuery->inRandomOrder()
            ->take($internationalFetchLimit)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name') // Deduplicate by university name
            ->take($internationalLimit)
            ->values(); // Reset keys
        
        // Merge spotlights with regular universities, deduplicate again by name, and shuffle
        $domesticUniversities = $spotlightData['domestic']
            ->merge($regularDomestic)
            ->unique('name')
            ->take(10)
            ->shuffle()
            ->values();
            
        $internationalUniversities = $spotlightData['international']
            ->merge($regularInternational)
            ->unique('name')
            ->take(30)
            ->shuffle()
            ->values();

        return [
            'has_category' => true,
            'category_key' => $categoryKey,
            'category_label' => $categoryLabel,
            'category_number' => $categoryNumber,
            'instructions' => [
                'domestic' => 'Up to 10 domestic institutions',
                'international' => 'Up to 30 international institutions',
                'other' => 'Other commended institutions (free text)',
            ],
            'country' => $countryName,
            'country_code' => $countryCode,
            'domestic_universities' => $domesticUniversities,
            'international_universities' => $internationalUniversities,
        ];
    }

    /**
     * Page 6: Influence Factors (Guidance)
     * Shows the 13 factors that the user will rate in the QS Survey.
     */
    protected function getPage6Data(Academic $academic): array
    {
        $countryCode = $academic->country;
        $countryName = $countryCode 
            ? (academic_options('countries')[$countryCode] ?? $countryCode)
            : 'your country';

        return [
            'country' => $countryName,
            'factors' => [
                'infrastructure' => 'Infrastructure',
                'industry_partnerships' => 'Partnerships with industry',
                'social_impact' => 'Social impact',
                'environmental_impact' => 'Environmental impact',
                'international_alumni' => 'International alumni',
                'admission_criteria' => 'Admission criteria',
                'volume_research' => 'Volume of research',
                'research_quality' => 'Research quality',
                'faculty_international' => "Faculty's international profile",
                'highly_cited' => 'Highly cited papers',
                'quality_graduates' => 'Quality of graduates',
                'teaching_quality' => 'Teaching quality',
                'other' => 'Other',
            ],
            'scale' => ['1 - No Influence', '2', '3', '4', '5 - Strong Influence'],
            'note' => 'This question will not be considered in rankings analysis - for QS research only.',
        ];
    }

    /**
     * Page 7: Subject Voting #1
     * Shows universities to nominate for the FIRST specific subject selected.
     */
    protected function getPage7Data(Academic $academic): array
    {
        if (!$academic->specific_subject_1) {
        return [
                'has_subject' => false,
                'message' => 'No specific subjects selected.',
            ];
        }

        $subjectKey = $academic->specific_subject_1;
        $subjectLabel = academic_options('specific_subjects')[$subjectKey] ?? $subjectKey;

        return $this->getSubjectVotingData($academic, $subjectKey, $subjectLabel, 1);
    }

    /**
     * Page 8: Subject Voting #2 (Conditional)
     * Shows universities to nominate for the SECOND specific subject selected.
     * This page is skipped if only one subject was selected.
     */
    protected function getPage8Data(Academic $academic): array
    {
        if (!$academic->specific_subject_2) {
            return [
                'has_subject' => false,
                'message' => 'Only one specific subject was selected. This page can be skipped.',
            ];
        }

        $subjectKey = $academic->specific_subject_2;
        $subjectLabel = academic_options('specific_subjects')[$subjectKey] ?? $subjectKey;

        return $this->getSubjectVotingData($academic, $subjectKey, $subjectLabel, 2);
    }

    /**
     * Helper method for subject voting data.
     * Provides 10 universities total (matching actual QS survey format for subject-specific voting).
     * Includes spotlight universities as priority, then fills with domestic and international mix.
     */
    protected function getSubjectVotingData(Academic $academic, string $subjectKey, string $subjectLabel, int $subjectNumber): array
    {
        $countryCode = $this->getAcademicCountryCode($academic);
        $countryName = $this->getAcademicCountryLabel($academic);

        // 1. Get spotlight universities FIRST (priority for QS Subject Rankings)
        $activeSurvey = QsSurvey::academic()->active()->first();
        $spotlightUniversities = collect();
        $spotlightIds = [];
        $spotlightNames = [];

        if ($activeSurvey) {
            $spotlightData = $this->spotlightService->getSpotlightUniversitiesForAcademic($activeSurvey, $academic);
            
            // Combine domestic + international spotlights (max 5 to leave room for balance)
            $spotlightUniversities = $spotlightData['domestic']
                ->merge($spotlightData['international'])
                ->unique('name')
                ->take(5);
            
            $spotlightIds = $spotlightData['spotlight_ids'];
            $spotlightNames = $spotlightUniversities->pluck('name')->toArray();
            
            // Store spotlight data in session for logging when academic progresses
            $sessionKey = "page" . (6 + $subjectNumber) . "_subject_spotlights";
            session([$sessionKey => $spotlightData['spotlights']->map(fn($s) => [
                'id' => $s->id,
                'shown_as' => $s->shown_as ?? 'international'
            ])->toArray()]);
        }

        // 2. Calculate remaining slots after spotlights
        $remainingSlots = 10 - $spotlightUniversities->count();
        
        // Allocate remaining slots: aim for ~2-3 domestic, rest international
        $domesticSlots = min(3, max(2, (int) ceil($remainingSlots / 2)));
        $internationalSlots = $remainingSlots - $domesticSlots;

        // 3. Get domestic universities (excluding spotlights and own university)
        // First try to get universities tagged with this subject
        $domesticQuery = University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', $countryCode)
                      ->orWhere('country', $countryName);
            })
            ->where('id', '!=', $academic->university_id);

        if (!empty($spotlightIds)) {
            $domesticQuery->whereNotIn('id', $spotlightIds);
        }
        if (!empty($spotlightNames)) {
            $domesticQuery->whereNotIn('name', $spotlightNames);
        }

        // Try tagged universities first
        $domesticTaggedQuery = clone $domesticQuery;
        $domesticTaggedUniversities = $domesticTaggedQuery
            ->bySubject($subjectKey)
            ->inRandomOrder()
            ->take($domesticSlots * 2)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name');

        // If not enough tagged, supplement with untagged
        $domesticUniversities = $domesticTaggedUniversities;
        if ($domesticUniversities->count() < $domesticSlots) {
            $additionalNeeded = $domesticSlots - $domesticUniversities->count();
            $excludeIds = $domesticUniversities->pluck('id')->toArray();
            
            $additionalDomestic = $domesticQuery
                ->whereNotIn('id', $excludeIds)
                ->inRandomOrder()
                ->take($additionalNeeded * 2)
                ->get(['id', 'name', 'country', 'city'])
                ->unique('name')
                ->take($additionalNeeded);
            
            $domesticUniversities = $domesticUniversities->merge($additionalDomestic);
        }
        $domesticUniversities = $domesticUniversities->take($domesticSlots)->values();

        // 4. Get international universities (excluding spotlights and own university)
        // First try to get universities tagged with this subject
        $internationalQuery = University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', '!=', $countryCode)
                      ->where('country', '!=', $countryName);
            })
            ->where('id', '!=', $academic->university_id);

        if (!empty($spotlightIds)) {
            $internationalQuery->whereNotIn('id', $spotlightIds);
        }
        if (!empty($spotlightNames)) {
            $internationalQuery->whereNotIn('name', $spotlightNames);
        }

        // Try tagged universities first
        $internationalTaggedQuery = clone $internationalQuery;
        $internationalTaggedUniversities = $internationalTaggedQuery
            ->bySubject($subjectKey)
            ->inRandomOrder()
            ->take($internationalSlots * 2)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name');

        // If not enough tagged, supplement with untagged
        $internationalUniversities = $internationalTaggedUniversities;
        if ($internationalUniversities->count() < $internationalSlots) {
            $additionalNeeded = $internationalSlots - $internationalUniversities->count();
            $excludeIds = $internationalUniversities->pluck('id')->toArray();
            
            $additionalInternational = $internationalQuery
                ->whereNotIn('id', $excludeIds)
                ->inRandomOrder()
                ->take($additionalNeeded * 2)
                ->get(['id', 'name', 'country', 'city'])
                ->unique('name')
                ->take($additionalNeeded);
            
            $internationalUniversities = $internationalUniversities->merge($additionalInternational);
        }
        $internationalUniversities = $internationalUniversities->take($internationalSlots)->values();

        // 5. Merge all universities: spotlights + domestic + international
        $universities = $spotlightUniversities
            ->merge($domesticUniversities)
            ->merge($internationalUniversities)
            ->unique('name')
            ->take(10)
            ->shuffle() // Randomize order so spotlights aren't always first
            ->values();

        return [
            'has_subject' => true,
            'subject_key' => $subjectKey,
            'subject_label' => $subjectLabel,
            'subject_number' => $subjectNumber,
            'instructions' => "Please identify up to ten institutions that demonstrates academic excellence in {$subjectLabel}.",
            'country' => $countryName,
            'country_code' => $countryCode,
            'universities' => $universities, // Single list of 10 total
            'spotlight_count' => $spotlightUniversities->count(),
        ];
    }

    /**
     * Page 9: Education Level Focus (Guidance)
     * Shows the education level question that determines if Business Schools page appears.
     */
    protected function getPage9Data(Academic $academic): array
    {
        return [
            'job_classification' => $this->getJobClassificationLabel($academic),
            'question' => "In your role as {$this->getJobClassificationLabel($academic)}, what level of education are you primarily focused on?",
            'options' => [
                'undergraduate' => 'Undergraduate',
                'masters' => 'Masters',
                'doctoral' => 'Doctoral Degree (PhD, DBA)',
                'executive' => 'Executive or Continuing Education',
                'all' => 'All',
                'other' => 'Other',
            ],
            'current_value' => $academic->education_level_focus,
            'current_label' => $this->getEducationLevelLabel($academic),
            'note' => 'If you select "Masters" or "All", you will also be asked about Business Schools.',
        ];
    }

    /**
     * Page 10B: Business Schools (Conditional - Copy-Paste)
     * Shows business schools to nominate. This page is SKIPPED if education_level_focus is not 'masters' or 'all'.
     * The skip logic is handled by getSkippablePages() method.
     */
    protected function getPage10Data(Academic $academic): array
    {
        $countryCode = $this->getAcademicCountryCode($academic);
        $countryName = $this->getAcademicCountryLabel($academic);
        
        // For Phase 1: Show all universities (no business school filtering)
        // In Phase 2, we can add subject tagging to filter business schools
        // Fetch extra to account for duplicates in the database, then deduplicate by name
        $universities = University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', '!=', $countryCode)
                      ->where('country', '!=', $countryName);
            })
            ->where('id', '!=', $academic->university_id)
            ->inRandomOrder()
            ->take(120) // Fetch 3x to ensure enough unique results after deduplication
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name') // Deduplicate by university name
            ->take(10) // Limit to 10 as per prototype
            ->shuffle()
            ->values(); // Reset keys

        return [
            'universities' => $universities,
        ];
    }

    /**
     * Page 10A: Social Engagement (Guidance)
     * Shows the 6 social engagement statements with saved selections from database.
     * ALL respondents see this page (convergence point).
     */
    protected function getPage11Data(Academic $academic): array
    {
        // Map database enum values to numeric scale (1-5)
        $scaleMap = [
            'strongly_disagree' => 1,
            'disagree' => 2,
            'neutral' => 3,
            'agree' => 4,
            'strongly_agree' => 5,
        ];

        return [
            'statements' => [
                'climate' => [
                    'text' => 'My university prioritizes minimizing its climate change impact in its day-to-day operations',
                    'value' => $scaleMap[$academic->social_climate_impact] ?? null,
                ],
                'disability' => [
                    'text' => 'My university has specific measures in place to support employees with disability',
                    'value' => $scaleMap[$academic->social_disability_support] ?? null,
                ],
                'lgbt' => [
                    'text' => 'My university is committed to supporting LGBT+ equality',
                    'value' => $scaleMap[$academic->social_lgbt_equality] ?? null,
                ],
                'gender' => [
                    'text' => 'My university is committed to supporting gender equality',
                    'value' => $scaleMap[$academic->social_gender_equality] ?? null,
                ],
                'ethics' => [
                    'text' => 'My university acts ethically in its teaching, its research, and its contribution to society',
                    'value' => $scaleMap[$academic->social_ethical_conduct] ?? null,
                ],
                'society' => [
                    'text' => 'My university is committed to making a positive impact on society',
                    'value' => $scaleMap[$academic->social_positive_impact] ?? null,
                ],
            ],
            'scale' => ['Strongly disagree', 'Disagree', 'Neither agree nor disagree', 'Agree', 'Strongly agree'],
        ];
    }

    /**
     * Page 12: Survey Completion Options
     * Shows "Thank You" message and optional sections.
     */
    protected function getPage12Data(Academic $academic): array
    {
        return [
            'optional_sections' => [
                'student_experience' => 'Your experience as a student',
                'global_flow' => "Your view on global students' flow",
                'online_learning' => 'Online learning',
            ],
        ];
    }

    /**
     * Page 13: Contact Preferences (Guidance)
     * Shows the contact preference options.
     */
    protected function getPage13Data(Academic $academic): array
    {
        return [
            'preferences' => [
                'insights' => [
                    'label' => 'Yes, I would like to receive further insights from QS',
                    'field' => 'contact_pref_insights',
                    'current_value' => $academic->contact_pref_insights,
                ],
                'research' => [
                    'label' => 'Yes, I would like to be contacted for further research',
                    'field' => 'contact_pref_research',
                    'current_value' => $academic->contact_pref_research,
                ],
                'future_surveys' => [
                    'label' => 'Yes, I would like to participate in future editions of the academic survey',
                    'field' => 'contact_pref_future_surveys',
                    'current_value' => $academic->contact_pref_future_surveys,
                ],
            ],
            'note' => 'Your details will not be passed to any third parties without your consent.',
        ];
    }

    /**
     * Page 14: Final Thank You (Survey Complete)
     * Shows final thank you message and completion summary.
     */
    protected function getPage14Data(Academic $academic): array
    {
        return [
            'summary' => [
                'academic_name' => $academic->full_name,
                'institution' => $academic->university?->name ?? 'Not specified',
                'broad_categories_count' => is_array($academic->broad_subject_categories) ? count($academic->broad_subject_categories) : 0,
                'specific_subjects_count' => ($academic->specific_subject_1 ? 1 : 0) + ($academic->specific_subject_2 ? 1 : 0),
            ],
        ];
    }

    /**
     * Get job classification label for display.
     */
    protected function getJobClassificationLabel(Academic $academic): string
    {
        if (!$academic->job_classification) {
            return 'Academic';
        }
        return academic_options('job_classifications')[$academic->job_classification] ?? $academic->job_classification;
    }

    /**
     * Get education level label for display.
     */
    protected function getEducationLevelLabel(Academic $academic): ?string
    {
        if (!$academic->education_level_focus) {
            return null;
        }
        
        $options = [
            'undergraduate' => 'Undergraduate',
            'masters' => 'Masters',
            'doctoral' => 'Doctoral Degree (PhD, DBA)',
            'executive' => 'Executive or Continuing Education',
            'all' => 'All',
            'other' => 'Other',
        ];
        
        return $options[$academic->education_level_focus] ?? $academic->education_level_focus;
    }

    /**
     * Get state/province label.
     */
    protected function getStateProvinceLabel(Academic $academic): ?string
    {
        if (!$academic->state_province) {
            return null;
        }

        $countryCode = $this->getAcademicCountryCode($academic);

        if ($countryCode === 'US') {
            return academic_options('us_states')[$academic->state_province] ?? $academic->state_province;
        }

        if ($countryCode === 'CN') {
            return academic_options('chinese_provinces')[$academic->state_province] ?? $academic->state_province;
        }

        return $academic->state_province;
    }

    /**
     * Get academic's country code.
     * Falls back to university's country if academic's country is not set.
     */
    protected function getAcademicCountryCode(Academic $academic): ?string
    {
        // First try academic's own country field
        if ($academic->country) {
            return $academic->country;
        }

        // Fallback to university's country
        if ($academic->university && $academic->university->country) {
            return $academic->university->country;
        }

        return null;
    }

    /**
     * Get academic's country label (full name).
     * Uses the countries option list to get the label.
     */
    protected function getAcademicCountryLabel(Academic $academic): ?string
    {
        $countryCode = $this->getAcademicCountryCode($academic);
        
        if (!$countryCode) {
            return null;
        }

        // Try to get label from countries options
        return academic_options('countries')[$countryCode] ?? $countryCode;
    }

    // =========================================================================
    // EMPLOYER SURVEY WIZARD METHODS
    // =========================================================================

    /**
     * Start the employer survey wizard for a specific employer contact.
     */
    public function startEmployerSurvey(EmployerContact $employerContact)
    {
        // Get active employer survey
        $activeSurvey = QsSurvey::employer()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->back()->with('error', 'No active QS Employer Survey available.');
        }

        // Capture system audit data
        $systemData = $this->captureSystemAuditData(request());
        
        // Get or create participation
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $employerContact->id,
        ], array_merge([
            'status' => 'pending',
            'current_page' => 1,
        ], $systemData));

        // If participation already exists, update system data
        if (!$participation->wasRecentlyCreated) {
            $participation->update($systemData);
        }

        // Start the participation if pending
        if ($participation->isPending()) {
            $participation->start();
            
            // Log survey started
            $this->activityLogger->logSurveyStarted($activeSurvey, $employerContact);
        }

        // Redirect to the current page
        return redirect()->route('qs-surveys.employer.page', [
            'employerContact' => $employerContact,
            'page' => $participation->current_page,
        ]);
    }

    /**
     * Start the employer survey wizard with IP address tracking.
     */
    public function startEmployerSurveyWithIp(Request $request, EmployerContact $employerContact)
    {
        $ipAddress = $request->input('ip_address');
        $confirmed = $request->input('confirmed', false);

        // Basic IP validation
        if (!$ipAddress || !filter_var($ipAddress, FILTER_VALIDATE_IP)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid IP address.',
            ], 422);
        }

        // Get active employer survey
        $activeSurvey = QsSurvey::employer()->active()->first();
        
        if (!$activeSurvey) {
            return response()->json([
                'success' => false,
                'message' => 'No active QS Employer Survey available.',
            ], 404);
        }

        // Check if IP is already used by someone else
        $existingWithIp = QsSurveyParticipation::where('qs_survey_id', $activeSurvey->id)
            ->where('ip_address', $ipAddress)
            ->where('participant_id', '!=', $employerContact->id)
            ->with('participant')
            ->first();

        // If IP is used by someone else and not confirmed, show warning
        if ($existingWithIp && !$confirmed) {
            $participant = $existingWithIp->participant;
            $participantName = $participant ? ($participant->given_name . ' ' . $participant->family_name) : 'Unknown';
            
            return response()->json([
                'success' => false,
                'warning' => true,
                'message' => "This IP address ({$ipAddress}) has already been used by: {$participantName}",
                'participant_name' => $participantName,
            ]);
        }

        // IP is new OR user confirmed - proceed with survey
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $employerContact->id,
        ], [
            'status' => 'pending',
            'current_page' => 1,
        ]);

        // Capture system audit data
        $systemData = $this->captureSystemAuditData($request);
        $systemData['ip_address'] = $ipAddress; // Use provided IP
        
        // Update participation with system audit data
        $participation->update($systemData);

        // Start the participation if pending
        if ($participation->isPending()) {
            $participation->start();
            
            // Log survey started
            $this->activityLogger->logSurveyStarted($activeSurvey, $employerContact, $ipAddress);
        }

        return response()->json([
            'success' => true,
            'redirect_url' => route('qs-surveys.employer.page', [
                'employerContact' => $employerContact,
                'page' => $participation->current_page,
            ]),
        ]);
    }

    /**
     * Show a specific page of the employer survey wizard.
     */
    public function employerWizardPage(EmployerContact $employerContact, int $page)
    {
        // Validate page number
        $page = max(1, min($page, QsSurveyParticipation::EMPLOYER_TOTAL_PAGES));

        // Load employer contact with relationships
        $employerContact->load(['employer', 'emails', 'graduatedFromUniversity', 'primaryRecruitmentUniversity']);

        // Get active survey and participation
        $activeSurvey = QsSurvey::employer()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->route('employer-contacts.show', $employerContact)
                ->with('error', 'No active QS Employer Survey available.');
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $employerContact->id,
        ])->with('surveyUrls')->first();

        if (!$participation) {
            return redirect()->route('qs-surveys.employer.start', $employerContact);
        }

        // Check if this page should be shown, if not redirect to next valid page
        if (!$this->shouldShowEmployerPage($employerContact, $page)) {
            $nextValidPage = $this->getNextEmployerPage($employerContact, $page - 1);
            return redirect()->route('qs-surveys.employer.page', [
                'employerContact' => $employerContact,
                'page' => $nextValidPage,
            ]);
        }

        // Update current page
        $participation->goToPage($page);

        // Calculate next and previous pages with conditional logic
        $nextPage = $this->getNextEmployerPage($employerContact, $page);
        $previousPage = $this->getPreviousEmployerPage($employerContact, $page);

        // Prepare page-specific data
        $pageData = $this->getEmployerPageData($employerContact, $page);

        return view("qs-surveys.employer-wizard.page{$page}", [
            'contact' => $employerContact,
            'employer' => $employerContact->employer,
            'participation' => $participation,
            'survey' => $activeSurvey,
            'currentPage' => $page,
            'totalPages' => QsSurveyParticipation::EMPLOYER_TOTAL_PAGES,
            'nextPage' => $nextPage,
            'previousPage' => $previousPage,
            'pageData' => $pageData,
        ]);
    }

    /**
     * Mark the employer survey as completed.
     */
    public function completeEmployerSurvey(EmployerContact $employerContact)
    {
        $activeSurvey = QsSurvey::employer()->active()->first();
        
        if (!$activeSurvey) {
            return redirect()->route('employer-contacts.show', $employerContact)
                ->with('error', 'No active QS Employer Survey available.');
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $employerContact->id,
        ])->first();

        if ($participation) {
            $participation->complete();
            
            // Log survey completed
            $this->activityLogger->logSurveyCompleted($activeSurvey, $participation);
        }

        return redirect()->route('employer-contacts.show', $employerContact)
            ->with('success', 'QS Employer Survey marked as completed!');
    }

    /**
     * Save voting data for employer survey.
     */
    public function saveEmployerVotingData(Request $request, EmployerContact $employerContact)
    {
        $validated = $request->validate([
            'page' => 'required|integer|min:1|max:' . QsSurveyParticipation::EMPLOYER_TOTAL_PAGES,
            'voting_type' => 'nullable|string',
            'universities_voted' => 'nullable|array',
            'universities_voted.*' => 'string',
            'skills_ratings' => 'nullable|array',
            'other_data' => 'nullable|array',
        ]);

        $activeSurvey = QsSurvey::employer()->active()->first();

        if (!$activeSurvey) {
            return response()->json(['success' => false, 'message' => 'No active survey'], 404);
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $employerContact->id,
        ])->first();

        if (!$participation) {
            return response()->json(['success' => false, 'message' => 'Participation not found'], 404);
        }

        // Merge new voting data with existing
        $existingVotingData = $participation->voting_data ?? [];
        $pageKey = "page_{$validated['page']}";
        
        $existingVotingData[$pageKey] = [
            'voting_type' => $validated['voting_type'] ?? null,
            'universities_voted' => $validated['universities_voted'] ?? [],
            'skills_ratings' => $validated['skills_ratings'] ?? [],
            'other_data' => $validated['other_data'] ?? [],
            'updated_at' => now()->toIso8601String(),
        ];

        $participation->update(['voting_data' => $existingVotingData]);

        return response()->json([
            'success' => true,
            'message' => 'Voting data saved successfully',
        ]);
    }

    /**
     * Get page-specific data for the employer wizard.
     */
    protected function getEmployerPageData(EmployerContact $contact, int $page): array
    {
        switch ($page) {
            case 1:
                return $this->getEmployerPage1Data($contact);
            case 2:
                return $this->getEmployerPage2Data($contact);
            case 3:
                return $this->getEmployerPage3Data($contact);
            case 4:
                return $this->getEmployerPage4Data($contact);
            case 5:
                return $this->getEmployerPage5Data($contact);
            case 6:
                return $this->getEmployerPage6Data($contact);
            case 7:
                return $this->getEmployerPage7Data($contact);
            case 8:
                return $this->getEmployerPage8Data($contact);
            case 9:
                return $this->getEmployerPage9Data($contact);
            case 10:
                return $this->getEmployerPage10Data($contact);
            case 11:
                return $this->getEmployerPage11Data($contact);
            case 12:
                return $this->getEmployerPage12Data($contact);
            case 13:
                return $this->getEmployerPage13Data($contact);
            case 14:
                return $this->getEmployerPage14Data($contact);
            case 15:
                return $this->getEmployerPage15Data($contact);
            case 16:
                return $this->getEmployerPage16Data($contact);
            case 17:
                return $this->getEmployerPage17Data($contact);
            case 18:
                return $this->getEmployerPage18Data($contact);
            case 19:
                return $this->getEmployerPage19Data($contact);
            case 20:
                return $this->getEmployerPage20Data($contact);
            case 21:
                return $this->getEmployerPage21Data($contact);
            case 22:
                return $this->getEmployerPage22Data($contact);
            case 23:
                return $this->getEmployerPage23Data($contact);
            default:
                return [];
        }
    }

    /**
     * Page 1: Personal & Company Details
     */
    protected function getEmployerPage1Data(EmployerContact $contact): array
    {
        // Page 1: Welcome & Demographics - 6 fields only (per QS Survey prototype)
        return [
            'fields' => [
                'given_name' => [
                    'label' => 'First Name',
                    'value' => $contact->given_name,
                    'required' => false,
                ],
                'family_name' => [
                    'label' => 'Last Name',
                    'value' => $contact->family_name,
                    'required' => false,
                ],
                'company_name' => [
                    'label' => 'Company/Organisation',
                    'value' => $contact->employer?->name,
                    'required' => false,
                ],
                'email' => [
                    'label' => 'Email Address',
                    'value' => $contact->primary_email,
                    'required' => false,
                    'help_text' => 'Please provide a valid professional email address for verification purposes.',
                ],
                'linkedin_url' => [
                    'label' => 'LinkedIn profile',
                    'value' => $contact->linkedin_url,
                    'required' => false,
                ],
                'website_url' => [
                    'label' => 'Organisation Website',
                    'value' => $contact->employer?->website_url,
                    'required' => false,
                ],
            ],
            'contact' => $contact,
        ];
    }

    /**
     * Page 2: Role Category Selection
     */
    protected function getEmployerPage2Data(EmployerContact $contact): array
    {
        $roleCategories = \App\Models\RoleCategory::getOptions();
        
        // Role category options as per QS Survey prototype (using correct database slugs)
        $roleCategoryOptions = [
            'c_level' => 'C-level (eg. CEO, CFO, CTO, COO, etc)',
            'director' => 'Director',
            'hr_recruitment' => 'Human Resources / Recruitment',
            'manager' => 'Manager',
            'consultant_advisor' => 'Consultant / Advisor',
            'analyst_specialist' => 'Analyst / Specialist',
            'administrator_coordinator' => 'Administrator / Coordinator',
        ];
        
        // Get the current role category value and label
        $currentValue = $contact->role_category;
        $currentLabel = $roleCategories[$currentValue] ?? $roleCategoryOptions[$currentValue] ?? $currentValue;
        
        return [
            'question' => 'Please select the category that best reflects your role',
            'current_value' => $currentValue,
            'current_label' => $currentLabel,
            'options' => $roleCategoryOptions,
            'contact' => $contact,
        ];
    }

    /**
     * Page 3: Management, Location & Education (Demographics)
     * - Management question is conditional (only for Path B roles)
     * - Location has conditional State/Province for USA/China
     */
    protected function getEmployerPage3Data(EmployerContact $contact): array
    {
        $countries = \App\Models\Country::getOptions();
        $educationLevels = \App\Models\EducationLevel::getOptions();
        $genders = config('employer_options.genders', []);
        
        // Determine if management question should show (Path B roles)
        // Path B = Junior roles: Consultant/Advisor, Analyst/Specialist, Administrator/Coordinator
        // These roles need to answer "Does your role involve managing staff?"
        $pathBRoles = ['consultant_advisor', 'analyst_specialist', 'administrator_coordinator'];
        $showManagementQuestion = in_array($contact->role_category, $pathBRoles);
        
        // Gender options per prototype
        $genderOptions = [
            'female' => 'Female',
            'male' => 'Male',
            'other' => 'Other',
            'prefer_not_to_say' => 'Prefer not to say',
        ];
        
        // Education options per prototype
        $educationOptions = [
            'secondary' => 'Secondary',
            'undergraduate' => 'Undergraduate degree',
            'masters' => 'Masters degree',
            'doctoral' => 'Doctoral degree',
            'other' => 'Other',
            'none' => 'None',
        ];
        
        // Get state/province if applicable
        $stateProvinceValue = null;
        $stateProvinceLabel = null;
        if ($contact->country === 'US' || $contact->country === 'United States') {
            $usStates = config('employer_options.us_states', []);
            $stateProvinceValue = $contact->state_province;
            $stateProvinceLabel = $usStates[$contact->state_province] ?? $contact->state_province;
        } elseif ($contact->country === 'CN' || $contact->country === 'China Mainland') {
            $chinaProvinces = config('employer_options.china_provinces', []);
            $stateProvinceValue = $contact->state_province;
            $stateProvinceLabel = $chinaProvinces[$contact->state_province] ?? $contact->state_province;
        }
        
        return [
            // Management question (conditional)
            'show_management_question' => $showManagementQuestion,
            'management_question' => 'Does your current role involve managing or supervising staff?',
            'manages_staff' => $contact->manages_staff,
            'manages_staff_label' => $contact->manages_staff === true ? 'Yes' : ($contact->manages_staff === false ? 'No' : null),
            
            // Location
            'location_question' => 'Please select the country/territory you are most familiar with in terms of Higher Education:',
            'country' => $contact->country,
            'country_label' => $countries[$contact->country] ?? $contact->country,
            'state_province' => $stateProvinceValue,
            'state_province_label' => $stateProvinceLabel,
            'show_state_province' => in_array($contact->country, ['US', 'United States', 'CN', 'China Mainland']),
            
            // Gender
            'gender_question' => 'Gender',
            'gender_help' => 'Answers to this question are for additional demographic information purpose and will be published in aggregate form only.',
            'gender' => $contact->gender,
            'gender_label' => $genderOptions[$contact->gender] ?? $genders[$contact->gender] ?? $contact->gender,
            'gender_options' => $genderOptions,
            
            // Education
            'education_question' => 'Please indicate your highest educational attainment:',
            'highest_education' => $contact->highest_education,
            'highest_education_label' => $educationOptions[$contact->highest_education] ?? $educationLevels[$contact->highest_education] ?? $contact->highest_education,
            'education_options' => $educationOptions,
            
            // Institution
            'institution_question' => 'Please type in the institution from which you most recently graduated',
            'institution_help' => 'Select your institution. Please skip this question in case you have not completed a degree course.',
            'graduated_from_university' => $contact->graduatedFromUniversity?->name,
            
            'contact' => $contact,
        ];
    }

    /**
     * Page 4: Graduation Timing (Conditional - skipped if education is "Secondary")
     */
    protected function getEmployerPage4Data(EmployerContact $contact): array
    {
        // Graduation timing options per prototype (using correct database slugs)
        $graduationTimingOptions = [
            'less_than_1_year' => 'Less than 1 year',
            '1_to_5_years' => 'Between 1 and 5 years',
            '6_to_10_years' => 'Between 6 and 10 years',
            '11_to_15_years' => 'Between 11 and 15 years',
            '16_to_20_years' => 'Between 16 and 20 years',
            'more_than_20_years' => 'More than 20 years',
        ];
        
        // Get the stored value from masters_graduation_timing field
        $currentValue = $contact->masters_graduation_timing;
        $currentLabel = $graduationTimingOptions[$currentValue] ?? $currentValue;
        
        return [
            'question' => 'How long ago did you finish your last degree course?',
            'is_conditional' => true,
            'skip_condition' => 'This page is skipped if "Secondary" was selected for education level.',
            'current_value' => $currentValue,
            'current_label' => $currentLabel,
            'options' => $graduationTimingOptions,
            'contact' => $contact,
        ];
    }

    /**
     * Page 5: Hiring Decision Levels
     */
    protected function getEmployerPage5Data(EmployerContact $contact): array
    {
        // Page 5: Main Industry Selection (per prototype)
        $industries = \App\Models\Industry::getOptions();
        
        $mainIndustry = $contact->employer?->main_industry;
        $mainIndustryLabel = $mainIndustry ? ($industries[$mainIndustry] ?? $mainIndustry) : null;

        return [
            'question' => 'Main Industry',
            'current_value' => $mainIndustry,
            'current_label' => $mainIndustryLabel,
            'options' => $industries,
            'contact' => $contact,
        ];
    }

    /**
     * Page 6: Organisation Size
     */
    protected function getEmployerPage6Data(EmployerContact $contact): array
    {
        $organizationSizes = \App\Models\OrganizationSize::getOptions();
        
        $currentSize = $contact->employer?->organization_size;
        $currentSizeLabel = $currentSize ? ($organizationSizes[$currentSize] ?? $currentSize) : null;

        return [
            'question' => 'How large is your organisation?',
            'current_value' => $currentSize,
            'current_label' => $currentSizeLabel,
            'options' => $organizationSizes,
            'contact' => $contact,
        ];
    }

    /**
     * Page 7: Graduate Business Programs (Conditional: only if MBA track)
     */
    protected function getEmployerPage7Data(EmployerContact $contact): array
    {
        // Page 7: Hiring Decision Levels (per QS Survey prototype)
        // This is a CRITICAL branching point that determines Pages 8-9
        $hiringDecisionLevels = \App\Models\HiringDecisionLevel::getOptions();
        
        $selectedLevels = $contact->hiring_decision_levels ?? [];
        $selectedLabels = [];
        foreach ($selectedLevels as $level) {
            $selectedLabels[] = $hiringDecisionLevels[$level] ?? $level;
        }

        // Check if MBA is selected (affects Pages 8-9 conditional flow)
        $hasMbaSelected = in_array('masters_mba', $selectedLevels) || in_array('masters_business', $selectedLevels);
        $hasNotInvolved = in_array('not_involved', $selectedLevels);

        return [
            'question' => 'Please identify the levels of hiring decisions you have been involved with in the last five years',
            'current_values' => $selectedLevels,
            'current_labels' => $selectedLabels,
            'options' => $hiringDecisionLevels,
            'has_mba_selected' => $hasMbaSelected,
            'has_not_involved' => $hasNotInvolved,
            'is_branching_point' => true,
            'contact' => $contact,
        ];
    }

    /**
     * Page 8: Disciplines
     */
    protected function getEmployerPage8Data(EmployerContact $contact): array
    {
        // Page 8: Conditional content based on Page 7 selection
        // - If MBA selected → Graduate Business Programs
        // - If Non-MBA only → Regional Experience
        
        $hiringLevels = $contact->hiring_decision_levels ?? [];
        $hasMba = in_array('masters_business', $hiringLevels) || in_array('masters_mba', $hiringLevels);
        
        if ($hasMba) {
            // MBA Path: Show Graduate Business Programs
            $graduateBusinessPrograms = \App\Models\GraduateBusinessProgram::getOptions();
            
            $selectedPrograms = $contact->graduate_business_programs ?? [];
            $selectedLabels = [];
            foreach ($selectedPrograms as $program) {
                $selectedLabels[] = $graduateBusinessPrograms[$program] ?? $program;
            }

            return [
                'page_type' => 'graduate_business_programs',
                'question' => 'Please identify the types of graduate business programs you have or would consider recruiting talent from:',
                'help_text' => 'Please tick all that apply',
                'current_values' => $selectedPrograms,
                'current_labels' => $selectedLabels,
                'options' => $graduateBusinessPrograms,
                'next_page_note' => 'Next: Regional Experience (Page 9)',
                'contact' => $contact,
            ];
        } else {
            // Non-MBA Path: Show Regional Experience directly
            $recruitmentRegions = \App\Models\RecruitmentRegion::getOptions();
            
            $selectedRegions = $contact->recruitment_regions ?? [];
            $selectedLabels = [];
            foreach ($selectedRegions as $region) {
                $selectedLabels[] = $recruitmentRegions[$region] ?? $region;
            }

            return [
                'page_type' => 'regional_experience',
                'section_header' => 'Regional Experience',
                'question' => 'Please specify the regions from which you will recruit this year or have experience of recruiting from in the last five years',
                'help_text' => 'Regions you specify now will define your array of choices when nominating International Universities.',
                'current_values' => $selectedRegions,
                'current_labels' => $selectedLabels,
                'options' => $recruitmentRegions,
                'required' => true,
                'next_page_note' => 'Next: Page 10 (University Nominations) - Page 9 is skipped for Non-MBA path',
                'contact' => $contact,
            ];
        }
    }

    /**
     * Page 9: Regional Experience (MBA Path Only)
     * This page only shows if MBA was selected on Page 7
     */
    protected function getEmployerPage9Data(EmployerContact $contact): array
    {
        // Page 9: Regional Experience for MBA path
        // (Non-MBA path gets Regional Experience on Page 8 instead)
        $recruitmentRegions = \App\Models\RecruitmentRegion::getOptions();
        
        $selectedRegions = $contact->recruitment_regions ?? [];
        $selectedLabels = [];
        foreach ($selectedRegions as $region) {
            $selectedLabels[] = $recruitmentRegions[$region] ?? $region;
        }

        return [
            'page_type' => 'regional_experience',
            'section_header' => 'Regional Experience',
            'question' => 'Please specify the regions from which you will recruit this year or have experience of recruiting from in the last five years',
            'help_text' => 'Regions you specify now will define your array of choices when nominating International Universities.',
            'current_values' => $selectedRegions,
            'current_labels' => $selectedLabels,
            'options' => $recruitmentRegions,
            'required' => true,
            'mba_path_note' => 'This page appears because you selected MBA/Graduate Business School on Page 7.',
            'contact' => $contact,
        ];
    }

    /**
     * Page 10: Domestic University Votes (CORE VOTING)
     */
    protected function getEmployerPage10Data(EmployerContact $contact): array
    {
        // Page 10: Top Universities - CONVERGENCE POINT
        // Both domestic (10) and international (30) universities on the same page
        // Similar to Academic Survey Page 4 - shows random universities with spotlights
        
        $countries = \App\Models\Country::getOptions();
        $countryCode = $contact->country;
        $countryName = $countryCode ? ($countries[$countryCode] ?? $countryCode) : 'your country';
        
        // Get selected regions from Page 8/9 for international university filtering
        $recruitmentRegions = \App\Models\RecruitmentRegion::getOptions();
        $selectedRegions = $contact->recruitment_regions ?? [];
        $selectedRegionLabels = [];
        foreach ($selectedRegions as $region) {
            $selectedRegionLabels[] = $recruitmentRegions[$region] ?? $region;
        }
        
        // Check if "not involved" path (no regions selected)
        $hiringLevels = $contact->hiring_decision_levels ?? [];
        $notInvolved = in_array('not_involved', $hiringLevels);
        
        // Get spotlight universities for this employer contact
        $activeSurvey = \App\Models\QsSurvey::employer()->active()->first();
        $spotlightData = ['domestic' => collect(), 'international' => collect(), 'spotlight_ids' => [], 'spotlights' => collect()];
        
        if ($activeSurvey) {
            $spotlightData = $this->spotlightService->getSpotlightUniversitiesForEmployer($activeSurvey, $contact);
        }
        
        $spotlightIds = $spotlightData['spotlight_ids'] ?? [];
        $spotlightNames = $spotlightData['domestic']->pluck('name')
            ->merge($spotlightData['international']->pluck('name'))
            ->unique()
            ->toArray();
        
        // Get domestic universities (same country as employer contact)
        $domesticSpotlightCount = $spotlightData['domestic']->count();
        $domesticLimit = max(0, 10 - $domesticSpotlightCount);
        $domesticFetchLimit = $domesticLimit * 3; // Fetch extra to account for duplicates
        
        $domesticQuery = \App\Models\University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', $countryCode)
                      ->orWhere('country', $countryName);
            });
        
        if (!empty($spotlightIds)) {
            $domesticQuery->whereNotIn('id', $spotlightIds);
        }
        
        if (!empty($spotlightNames)) {
            $domesticQuery->whereNotIn('name', $spotlightNames);
        }
        
        $regularDomestic = $domesticQuery->inRandomOrder()
            ->take($domesticFetchLimit)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name')
            ->take($domesticLimit)
            ->values();
        
        // Get international universities (different country)
        $internationalSpotlightCount = $spotlightData['international']->count();
        $internationalLimit = max(0, 30 - $internationalSpotlightCount);
        $internationalFetchLimit = $internationalLimit * 3;
        
        $internationalQuery = \App\Models\University::where(function ($query) use ($countryCode, $countryName) {
                $query->where('country', '!=', $countryCode)
                      ->where('country', '!=', $countryName);
            });
        
        if (!empty($spotlightIds)) {
            $internationalQuery->whereNotIn('id', $spotlightIds);
        }
        
        if (!empty($spotlightNames)) {
            $internationalQuery->whereNotIn('name', $spotlightNames);
        }
        
        $regularInternational = $internationalQuery->inRandomOrder()
            ->take($internationalFetchLimit)
            ->get(['id', 'name', 'country', 'city'])
            ->unique('name')
            ->take($internationalLimit)
            ->values();
        
        // Merge spotlights with regular universities, deduplicate, and shuffle
        $domesticUniversities = $spotlightData['domestic']
            ->merge($regularDomestic)
            ->unique('name')
            ->take(10)
            ->shuffle()
            ->values();
            
        $internationalUniversities = $spotlightData['international']
            ->merge($regularInternational)
            ->unique('name')
            ->take(30)
            ->shuffle()
            ->values();
        
        return [
            'page_title' => 'Top Universities',
            'intro_text' => "From your experience please select up to 10 domestic ({$countryName}) universities and up to 30 international universities that produce the best graduates.",
            'detail_text' => 'These questions form the heart of your contribution to the QS World University Rankings®. Click on each university to copy its name, then paste into the QS survey. You must copy all displayed institutions before proceeding.',
            'country' => $countryName,
            'country_code' => $countryCode,
            
            // Domestic section
            'domestic_universities' => $domesticUniversities,
            'domestic_label' => "Leading Domestic Universities - {$countryName}",
            
            // International section
            'international_universities' => $internationalUniversities,
            'international_label' => 'Leading International Universities',
            'region_note' => $notInvolved ? null : 'NOTE: Universities beyond the regions you specified earlier may not be listed here.',
            'selected_regions' => $selectedRegionLabels,
            'not_involved_path' => $notInvolved,
            
            'instructions' => [
                'domestic' => 'Copy and paste up to 10 domestic universities into the QS survey',
                'international' => 'Copy and paste up to 30 international universities into the QS survey',
            ],
            
            'contact' => $contact,
        ];
    }

    /**
     * Page 11: International University Votes (CORE VOTING)
     */
    protected function getEmployerPage11Data(EmployerContact $contact): array
    {
        // Page 11: Disciplines & Specializations
        // Complex conditional logic - selecting certain disciplines reveals specialized sub-fields
        
        $disciplines = config('employer_options.preferred_disciplines', []);
        $engineeringSpecs = config('employer_options.engineering_specializations', []);
        $performingArtsFields = config('employer_options.performing_arts_fields', []);
        $artDesignFields = config('employer_options.art_design_fields', []);
        $computerScienceSpecs = config('employer_options.computer_science_specializations', []);
        $businessAdminFields = config('employer_options.business_admin_fields', []);
        
        // Get current selections
        $selectedDisciplines = $contact->preferred_disciplines ?? [];
        
        // Determine which conditional sections should be visible
        $showEngineering = in_array('engineering', $selectedDisciplines);
        $showPerformingArts = in_array('performing_arts', $selectedDisciplines);
        $showArtDesign = in_array('art_design', $selectedDisciplines);
        $showComputerScience = in_array('computer_science', $selectedDisciplines);
        $showBusiness = in_array('business_management', $selectedDisciplines);
        
        return [
            // Additional Universities text field
            'additional_universities' => [
                'question' => 'Please list any universities your company prefers to recruit from that did not appear in our list',
                'current_value' => $contact->additional_universities_text ?? '',
                'placeholder' => 'Enter university names...',
            ],
            
            // Primary Disciplines Selection
            'disciplines' => [
                'question' => 'From which of the following disciplines does your company prefer to recruit?',
                'current_value' => $selectedDisciplines,
                'options' => $disciplines,
            ],
            
            // Conditional: Engineering Specializations
            'engineering_specializations' => [
                'question' => 'From which of the following Engineering specializations does your company prefer to recruit?',
                'current_value' => $contact->engineering_specializations ?? [],
                'options' => $engineeringSpecs,
                'trigger_discipline' => 'engineering',
                'show' => $showEngineering,
            ],
            
            // Conditional: Performing Arts Fields
            'performing_arts_fields' => [
                'question' => 'Please select which of the Drama; Dance & Performing Arts fields does your company prefer to recruit?',
                'current_value' => $contact->performing_arts_fields ?? [],
                'options' => $performingArtsFields,
                'trigger_discipline' => 'performing_arts',
                'show' => $showPerformingArts,
            ],
            
            // Conditional: Art & Design Fields
            'art_design_fields' => [
                'question' => 'Please select which of the Art & Design fields does your company prefer to recruit?',
                'current_value' => $contact->art_design_fields ?? [],
                'options' => $artDesignFields,
                'trigger_discipline' => 'art_design',
                'show' => $showArtDesign,
            ],
            
            // Conditional: Computer Science Specializations
            'computer_science_specializations' => [
                'question' => 'From which of the following Computer Science specializations does your company prefer to recruit?',
                'current_value' => $contact->computer_science_specializations ?? [],
                'options' => $computerScienceSpecs,
                'trigger_discipline' => 'computer_science',
                'show' => $showComputerScience,
            ],
            
            // Conditional: Business & Administration Fields
            'business_admin_fields' => [
                'question' => 'Please select which of the Business and Administration fields you are specialized in:',
                'current_value' => $contact->business_admin_fields ?? [],
                'options' => $businessAdminFields,
                'trigger_discipline' => 'business_management',
                'show' => $showBusiness,
            ],
        ];
    }

    /**
     * Page 12: Business Schools - Global
     */
    protected function getEmployerPage12Data(EmployerContact $contact): array
    {
        // Page 12: Hiring Functions
        $hiringFunctions = config('employer_options.hiring_functions', []);
        $selectedFunctions = $contact->hiring_functions ?? [];
        
        return [
            'hiring_functions' => [
                'question' => 'Please specify the functions which you are engaged in hiring decisions:',
                'help_text' => 'Select all that apply',
                'current_value' => $selectedFunctions,
                'options' => $hiringFunctions,
            ],
        ];
    }

    /**
     * Page 13: Business Schools - Regional
     */
    protected function getEmployerPage13Data(EmployerContact $contact): array
    {
        // Page 13: Skills Importance Rating
        // Radio button matrix - 19 skills with 3-point scale
        $skills = config('employer_options.skills_importance', []);
        $scale = config('employer_options.skills_importance_scale', []);
        $ratings = $contact->skills_importance_ratings ?? [];
        
        // If no ratings exist, generate random ratings for display (Important or Very Important)
        if (empty($ratings)) {
            $possibleRatings = ['important', 'very_important'];
            foreach ($skills as $skillKey => $skillLabel) {
                $ratings[$skillKey] = $possibleRatings[array_rand($possibleRatings)];
            }
        }
        
        return [
            'section_header' => 'Skills & Forecast',
            'question' => 'Please rate the importance of each of the skills when hiring new graduates:',
            'skills' => $skills,
            'scale' => $scale,
            'ratings' => $ratings,
        ];
    }

    /**
     * Page 14: Skills Importance Rating
     */
    protected function getEmployerPage14Data(EmployerContact $contact): array
    {
        // Page 14: Skills Satisfaction by Country
        // Satisfaction matrix for graduates from the employer's country
        
        // Skills list for satisfaction (different order from Page 13)
        $skills = [
            'organizational' => 'Organizational skills',
            'emotional_intelligence' => 'Emotional Intelligence',
            'teamwork' => 'Ability to work in a team',
            'ethics_social' => 'Ethics & Social Responsibility',
            'subject_depth' => 'Depth of knowledge in subject',
            'communication' => 'Communication',
            'critical_thinking' => 'Critical thinking',
            'problem_solving' => 'Problem-solving',
            'leadership' => 'Leadership',
            'analytical_quantitative' => 'Analytical / quantitative skills',
            'creativity' => 'Creativity',
            'sustainability' => 'Sustainability mindset',
            'negotiating_sales' => 'Negotiating skills & Sales',
            'active_learning' => 'Active learning',
            'entrepreneurship' => 'Entrepreneurial mindset',
            'interpersonal' => 'Interpersonal skills',
            'business_management' => 'Business Management',
            'language' => 'Language skills',
            'resilience_flexibility' => 'Resilience & Flexibility',
        ];
        
        $scale = [
            'not_satisfied' => 'Not satisfied',
            'satisfied' => 'Satisfied',
            'very_satisfied' => 'Very satisfied',
        ];
        
        // Get country name for display
        $countries = \App\Models\Country::getOptions();
        $countryCode = $contact->country;
        $countryName = $countryCode ? ($countries[$countryCode] ?? $countryCode) : 'your country';
        
        // Get existing ratings or generate random for display
        $ratings = $contact->skills_satisfaction_domestic ?? [];
        if (empty($ratings)) {
            $possibleRatings = ['satisfied', 'very_satisfied'];
            foreach ($skills as $skillKey => $skillLabel) {
                $ratings[$skillKey] = $possibleRatings[array_rand($possibleRatings)];
            }
        }
        
        return [
            'country_name' => $countryName,
            'question' => "For graduates of universities in {$countryName} that you nominated in the previous section, please rate your satisfaction level with each of the skills below:",
            'skills' => $skills,
            'scale' => $scale,
            'ratings' => $ratings,
        ];
    }

    /**
     * Page 15: Skills Satisfaction - Domestic Universities
     */
    protected function getEmployerPage15Data(EmployerContact $contact): array
    {
        // Page 15: Most Active Recruitment University
        // Single university selection - autocomplete search
        
        // Get the currently selected university
        $selectedUniversityId = $contact->primary_recruitment_university_id;
        $selectedUniversity = null;
        
        if ($selectedUniversityId) {
            $selectedUniversity = \App\Models\University::find($selectedUniversityId);
        }
        
        return [
            'question' => 'Please select the university which you recruit most actively from:',
            'help_text' => 'Typing in the box should return a number of matching institutions - click on the one you are looking for to define your choice. Try and choose a unique part of the name for best results. If no match is found, hit [Enter] to add your institution.',
            'selected_university' => $selectedUniversity,
            'selected_university_id' => $selectedUniversityId,
        ];
    }

    /**
     * Page 16: Primary Recruitment University
     */
    protected function getEmployerPage16Data(EmployerContact $contact): array
    {
        // Page 16: Skills Satisfaction by University
        // Satisfaction matrix for the specific university selected on Page 15
        
        // Skills list for this page (different order from Pages 13 and 14)
        $skills = [
            'ethics_social' => 'Ethics & Social Responsibility',
            'entrepreneurship' => 'Entrepreneurial mindset',
            'organizational' => 'Organizational skills',
            'business_management' => 'Business Management',
            'negotiating_sales' => 'Negotiating skills & Sales',
            'emotional_intelligence' => 'Emotional Intelligence',
            'subject_depth' => 'Depth of knowledge in subject',
            'active_learning' => 'Active learning',
            'analytical_quantitative' => 'Analytical / quantitative skills',
            'sustainability' => 'Sustainability mindset',
            'resilience_flexibility' => 'Resilience & Flexibility',
            'creativity' => 'Creativity',
            'communication' => 'Communication',
            'teamwork' => 'Ability to work in a team',
            'critical_thinking' => 'Critical thinking',
            'problem_solving' => 'Problem-solving',
            'interpersonal' => 'Interpersonal skills',
            'leadership' => 'Leadership',
            'language' => 'Language skills',
        ];
        
        $scale = [
            'not_satisfied' => 'Not satisfied',
            'satisfied' => 'Satisfied',
            'very_satisfied' => 'Very satisfied',
        ];
        
        // Get the university selected on Page 15
        $selectedUniversity = $contact->primaryRecruitmentUniversity;
        $universityName = $selectedUniversity ? $selectedUniversity->name : 'the university you most actively recruit from';
        
        // Get existing ratings or generate random for display
        $ratings = $contact->skills_satisfaction_primary ?? [];
        if (empty($ratings)) {
            $possibleRatings = ['satisfied', 'very_satisfied'];
            foreach ($skills as $skillKey => $skillLabel) {
                $ratings[$skillKey] = $possibleRatings[array_rand($possibleRatings)];
            }
        }
        
        return [
            'question' => 'Rate your satisfaction level with each of the skills below based on the university you most actively recruit from:',
            'university_name' => $universityName,
            'selected_university' => $selectedUniversity,
            'skills' => $skills,
            'scale' => $scale,
            'ratings' => $ratings,
        ];
    }

    /**
     * Page 17: Skills Satisfaction - Primary University
     */
    protected function getEmployerPage17Data(EmployerContact $contact): array
    {
        // Page 17: International Study Experience
        // Simple Yes/No question
        
        return [
            'question' => 'Do you actively seek or attribute value to an international study experience when recruiting graduates?',
            'current_value' => $contact->values_international_experience,
            'options' => [
                true => 'Yes',
                false => 'No',
            ],
        ];
    }

    /**
     * Page 18: International Experience
     */
    protected function getEmployerPage18Data(EmployerContact $contact): array
    {
        // Page 18: Occupational Categories Selection
        // 41 checkbox options for job categories
        
        $occupationalCategories = config('employer_options.qs_occupational_categories', []);
        $selectedCategories = $contact->occupational_categories ?? [];
        
        return [
            'intro_text' => "In this final section, you are invited to share which roles matter most to your company and how they connect to skills demands. By completing this part, you'll receive exclusive access to a benchmark report, allowing you to compare your results with those of peers across your industry.",
            'question' => 'From the list below, please select all the occupational categories relevant to your recruitment:',
            'categories' => $occupationalCategories,
            'selected_categories' => $selectedCategories,
        ];
    }

    /**
     * Page 19: Occupational Categories (Conditional: only if values international experience)
     */
    /**
     * Page 19: Occupation-Specific Skills Selection
     * Skills shown are filtered based on occupational categories selected on Page 18
     */
    protected function getEmployerPage19Data(EmployerContact $contact): array
    {
        $occupationSkillsConfig = config('employer_options.occupation_skills', []);
        $occupationalCategories = config('employer_options.qs_occupational_categories', []);
        
        // Get selected occupational categories from Page 18
        $selectedCategories = $contact->occupational_categories ?? [];
        
        // Build list of available skills based on selected occupational categories
        $availableSkills = [];
        $categorySkillsMap = [];
        
        foreach ($selectedCategories as $category) {
            if (isset($occupationSkillsConfig[$category])) {
                $categorySkillsMap[$category] = $occupationSkillsConfig[$category];
                foreach ($occupationSkillsConfig[$category] as $skill) {
                    $availableSkills[$skill] = $skill;
                }
            }
        }
        
        // Sort skills alphabetically
        ksort($availableSkills);
        
        // Get existing selected skills
        $selectedSkills = $contact->occupation_skills_selected ?? [];
        
        // Get category labels for display
        $selectedCategoryLabels = [];
        foreach ($selectedCategories as $category) {
            $selectedCategoryLabels[$category] = $occupationalCategories[$category] ?? $category;
        }
        
        return [
            'question' => 'Based on the occupations you selected, please identify the skills which you consider the most important when hiring graduates',
            'note' => 'The skills shown below are filtered based on your occupational category selections from the previous page. You may select multiple skills.',
            'available_skills' => $availableSkills,
            'selected_skills' => $selectedSkills,
            'selected_categories' => $selectedCategories,
            'selected_category_labels' => $selectedCategoryLabels,
            'category_skills_map' => $categorySkillsMap,
            'contact' => $contact,
        ];
    }

    /**
     * Page 20: Contact Preferences & Completion
     */
    /**
     * Page 20: Skills Satisfaction by Country (Filtered by Page 19 skills)
     * Shows only skills selected on Page 19 for satisfaction rating
     */
    protected function getEmployerPage20Data(EmployerContact $contact): array
    {
        // Get skills selected on Page 19
        $selectedSkills = $contact->occupation_skills_selected ?? [];
        
        // Get country name for display
        $countryName = 'your country';
        if ($contact->country) {
            $country = \App\Models\Country::find($contact->country);
            $countryName = $country?->name ?? $contact->country;
        }
        
        // Satisfaction scale (same as other satisfaction pages)
        $satisfactionScale = [
            'not_satisfied' => 'Not satisfied',
            'satisfied' => 'Satisfied',
            'very_satisfied' => 'Very satisfied',
        ];
        
        // Get existing ratings or generate random ones for display
        $existingRatings = $contact->occupation_skills_satisfaction ?? [];
        
        $skillsRatings = [];
        foreach ($selectedSkills as $skill) {
            $skillKey = is_string($skill) ? strtolower(str_replace([' ', '/', '(', ')', '+', '#'], ['_', '_', '', '', 'plus', 'sharp'], $skill)) : $skill;
            
            if (isset($existingRatings[$skillKey])) {
                $skillsRatings[$skill] = $existingRatings[$skillKey];
            } else {
                // Randomly assign satisfied or very_satisfied for demo
                $skillsRatings[$skill] = rand(0, 1) === 0 ? 'satisfied' : 'very_satisfied';
            }
        }
        
        return [
            'context_text' => "For graduates of universities in <strong>{$countryName}</strong> that you nominated in the previous section, please rate your satisfaction level with each of the skills below:",
            'country_name' => $countryName,
            'skills' => $selectedSkills,
            'skills_ratings' => $skillsRatings,
            'satisfaction_scale' => $satisfactionScale,
            'contact' => $contact,
        ];
    }

    /**
     * Page 21: Skills Satisfaction by University (Filtered by Page 19 skills)
     * Rates satisfaction for graduates from the single most active recruitment university
     */
    protected function getEmployerPage21Data(EmployerContact $contact): array
    {
        // Get skills selected on Page 19
        $selectedSkills = $contact->occupation_skills_selected ?? [];
        
        // Get primary recruitment university from Page 15
        $universityName = 'your primary recruitment university';
        if ($contact->primary_recruitment_university_id) {
            $university = \App\Models\University::find($contact->primary_recruitment_university_id);
            $universityName = $university?->name ?? $universityName;
        }
        
        // Satisfaction scale (same as Page 20)
        $satisfactionScale = [
            'not_satisfied' => 'Not satisfied',
            'satisfied' => 'Satisfied',
            'very_satisfied' => 'Very satisfied',
        ];
        
        // Get existing ratings for university-specific satisfaction
        // Using a separate field from Page 20's country-based ratings
        $existingRatings = $contact->occupation_skills_satisfaction_university ?? [];
        
        $skillsRatings = [];
        foreach ($selectedSkills as $skill) {
            $skillKey = is_string($skill) ? strtolower(str_replace([' ', '/', '(', ')', '+', '#'], ['_', '_', '', '', 'plus', 'sharp'], $skill)) : $skill;
            
            if (isset($existingRatings[$skillKey])) {
                $skillsRatings[$skill] = $existingRatings[$skillKey];
            } else {
                // Randomly assign satisfied or very_satisfied for demo
                $skillsRatings[$skill] = rand(0, 1) === 0 ? 'satisfied' : 'very_satisfied';
            }
        }
        
        return [
            'context_text' => 'Rate your satisfaction level with each of the skills below based on the university you most actively recruit from:',
            'university_name' => $universityName,
            'skills' => $selectedSkills,
            'skills_ratings' => $skillsRatings,
            'satisfaction_scale' => $satisfactionScale,
            'contact' => $contact,
        ];
    }

    /**
     * Page 22: Contact Preferences & Consent
     */
    protected function getEmployerPage22Data(EmployerContact $contact): array
    {
        $contactPreferences = config('employer_options.contact_preferences', [
            'benchmark_reports' => 'I would like to receive the QS Benchmark Reports',
            'recruitment_events' => 'I would like to receive information about QS recruitment events',
            'employer_branding' => 'I would like to receive information about employer branding opportunities',
            'graduate_recruitment' => 'I would like to receive information about graduate recruitment services',
            'newsletter' => 'I would like to receive the QS Employer Newsletter',
        ]);
        
        return [
            'question' => 'Would you like QS to contact you about any of the following?',
            'description' => 'Select all that apply. You can unsubscribe at any time.',
            'options' => $contactPreferences,
            'selected' => $contact->contact_preferences ?? [],
            'contact' => $contact,
        ];
    }

    /**
     * Page 23: Survey Completion
     */
    protected function getEmployerPage23Data(EmployerContact $contact): array
    {
        // Build a summary of the survey responses
        $summary = [];
        
        // Basic info
        $summary['contact_name'] = $contact->full_name;
        $summary['company'] = $contact->employer?->name ?? 'N/A';
        $summary['country'] = $contact->country ? (\App\Models\Country::find($contact->country)?->name ?? $contact->country) : 'N/A';
        
        // Counts
        $summary['domestic_universities_count'] = count($contact->domestic_university_votes ?? []);
        $summary['international_universities_count'] = count($contact->international_university_votes ?? []);
        $summary['disciplines_count'] = count($contact->preferred_disciplines ?? []);
        $summary['hiring_functions_count'] = count($contact->hiring_functions ?? []);
        $summary['occupational_categories_count'] = count($contact->occupational_categories ?? []);
        $summary['occupation_skills_count'] = count($contact->occupation_skills_selected ?? []);
        
        // Key selections
        $summary['values_international_experience'] = $contact->values_international_experience;
        
        // Primary university
        if ($contact->primary_recruitment_university_id) {
            $university = \App\Models\University::find($contact->primary_recruitment_university_id);
            $summary['primary_recruitment_university'] = $university?->name ?? 'Selected';
        }
        
        return [
            'summary' => $summary,
            'contact' => $contact,
            'completion_message' => 'Thank you for completing the QS Global Employer Survey!',
            'benchmark_note' => 'Based on your selections, you will receive a personalized benchmark report comparing your organization\'s hiring practices with industry peers.',
        ];
    }

    /**
     * Get state/province label for employer contact.
     */
    protected function getEmployerStateProvinceLabel(EmployerContact $contact): ?string
    {
        if (!$contact->state_province) {
            return null;
        }

        if ($contact->country === 'US') {
            return config("academic_options.us_states.{$contact->state_province}") ?? $contact->state_province;
        }

        if ($contact->country === 'CN') {
            return config("academic_options.chinese_provinces.{$contact->state_province}") ?? $contact->state_province;
        }

        return $contact->state_province;
    }

    /**
     * Determine if a specific employer wizard page should be shown based on conditional logic.
     * 
     * Conditional Pages:
     * - Page 3 (Masters Graduation Timing): Only if highest_education is masters, doctoral, or mba
     * - Page 7 (Graduate Business Programs): Only if hiring for masters_business (MBA track)
     * - Page 19 (Occupational Categories): Only if values_international_experience = true
     */
    protected function shouldShowEmployerPage(EmployerContact $contact, int $page): bool
    {
        $hiringLevels = $contact->hiring_decision_levels ?? [];
        
        // Check if "not involved" is selected - skips Pages 8 and 9
        $notInvolved = in_array('not_involved', $hiringLevels);
        
        // Check if MBA is selected (masters_business or masters_mba)
        $hasMba = in_array('masters_business', $hiringLevels) || in_array('masters_mba', $hiringLevels);
        
        // Check if non-MBA is selected (undergraduate, masters_non_business, doctoral)
        $hasNonMba = in_array('undergraduate', $hiringLevels) || 
                     in_array('masters_non_business', $hiringLevels) || 
                     in_array('doctoral', $hiringLevels);

        switch ($page) {
            case 4:
                // Page 4: Graduation Timing - SKIP if education is "Secondary"
                return $contact->highest_education !== 'secondary';

            case 8:
                // Page 8: Skip if "not involved" selected
                // Otherwise show for both MBA (Graduate Business Programs) and Non-MBA (Regional Experience)
                if ($notInvolved) {
                    return false;
                }
                return $hasMba || $hasNonMba;

            case 9:
                // Page 9: Regional Experience - Show ONLY if MBA was selected
                // (Non-MBA path shows Regional Experience on Page 8 instead)
                if ($notInvolved) {
                    return false;
                }
                return $hasMba;

            default:
                // All other pages show by default
                return true;
        }
    }

    /**
     * Get the next employer wizard page, skipping conditional pages that shouldn't be shown.
     */
    protected function getNextEmployerPage(EmployerContact $contact, int $currentPage): int
    {
        $maxPages = QsSurveyParticipation::EMPLOYER_TOTAL_PAGES;
        $nextPage = $currentPage + 1;

        while ($nextPage <= $maxPages && !$this->shouldShowEmployerPage($contact, $nextPage)) {
            $nextPage++;
        }

        return min($nextPage, $maxPages);
    }

    /**
     * Get the previous employer wizard page, skipping conditional pages that shouldn't be shown.
     */
    protected function getPreviousEmployerPage(EmployerContact $contact, int $currentPage): int
    {
        $prevPage = $currentPage - 1;

        while ($prevPage >= 1 && !$this->shouldShowEmployerPage($contact, $prevPage)) {
            $prevPage--;
        }

        return max($prevPage, 1);
    }

    /**
     * Save voting data for a specific page.
     */
    public function saveVotingData(Request $request, Academic $academic)
    {
        $validated = $request->validate([
            'page' => 'required|integer|min:1|max:' . QsSurveyParticipation::ACADEMIC_TOTAL_PAGES,
            'voting_type' => 'required|string|in:broad_subject,broad_subject_2,specific_subject,specific_subject_2,business_school',
            'domestic_voted' => 'nullable|array',
            'domestic_voted.*' => 'string',
            'international_voted' => 'nullable|array',
            'international_voted.*' => 'string',
            'other_commended' => 'nullable|string|max:2000',
            'displayed_domestic' => 'nullable|array',
            'displayed_domestic.*' => 'string',
            'displayed_international' => 'nullable|array',
            'displayed_international.*' => 'string',
        ]);

        $activeSurvey = QsSurvey::academic()->active()->first();
        
        if (!$activeSurvey) {
            return response()->json(['success' => false, 'message' => 'No active survey'], 404);
        }

        $participation = QsSurveyParticipation::where([
            'qs_survey_id' => $activeSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ])->first();

        if (!$participation) {
            return response()->json(['success' => false, 'message' => 'Participation not found'], 404);
        }

        // Get existing voting data or initialize
        $votingData = $participation->voting_data ?? [];

        // Collect spotlight university IDs for logging
        $spotlightIds = [];
        
        // Save based on voting type
        if ($validated['voting_type'] === 'broad_subject') {
            $votingData['broad_subject_voting'] = [
                'domestic' => $validated['domestic_voted'] ?? [],
                'international' => $validated['international_voted'] ?? [],
                'other_commended' => $validated['other_commended'] ?? null,
                'voted_at' => now()->toIso8601String(),
            ];
            
            // Also save what universities were displayed (for audit/reference)
            $votingData['displayed_universities'] = [
                'domestic' => $validated['displayed_domestic'] ?? [],
                'international' => $validated['displayed_international'] ?? [],
            ];
            
            // Log spotlight exposures now that academic has progressed past the page
            $spotlightData = session('page4_spotlights', []);
            if (!empty($spotlightData)) {
                $spotlights = collect($spotlightData)->map(function ($data) {
                    $spotlight = \App\Models\SpotlightUniversity::find($data['id']);
                    if ($spotlight) {
                        $spotlight->shown_as = $data['shown_as'];
                        // Collect spotlight IDs for comprehensive logging
                        return $spotlight;
                    }
                    return null;
                })->filter();
                
                $this->spotlightService->logSpotlightExposuresForAcademic($spotlights, $academic);
                
                // Get spotlight university IDs
                $spotlightIds = $spotlights->map(function($s) {
                    return $s->university_id;
                })->toArray();
                
                // Clear from session after logging
                session()->forget('page4_spotlights');
            }
            
            // Log comprehensive survey response snapshot
            try {
                $this->responseLogger->logVotingResponse(
                    $participation,
                    $academic,
                    $validated,
                    'broad_subject',
                    $validated['page'],
                    $spotlightIds
                );
            } catch (\Exception $e) {
                Log::error('Failed to log survey response snapshot', [
                    'error' => $e->getMessage(),
                    'academic_id' => $academic->id,
                    'participation_id' => $participation->id,
                ]);
                // Don't fail the request if logging fails
            }
        }

        $participation->update(['voting_data' => $votingData]);

        return response()->json([
            'success' => true,
            'message' => 'Voting data saved successfully',
            'data' => $votingData,
        ]);
    }

    // =========================================================================
    // ADD SURVEY LINK BY EMAIL SEARCH
    // =========================================================================

    /**
     * Search for a participant by email address.
     * For academics: Checks academic_emails first, then legacy_survey_data.
     * For employers: Checks employer_contact_emails.
     */
    public function searchByEmail(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = strtolower(trim($validated['email']));
        // Use survey type to determine search path (isolated architecture)
        $participantType = $qsSurvey->type;

        // =====================================================================
        // EMPLOYER CONTACT SEARCH
        // =====================================================================
        if ($participantType === 'employer') {
            // Search in employer_contact_emails table
            $employerEmail = EmployerContactEmail::where('email', $email)
                ->with(['contact.employer'])
                ->first();

            if ($employerEmail && $employerEmail->contact) {
                $contact = $employerEmail->contact;

                // Check if this contact already has participation in this survey
                $existingParticipation = QsSurveyParticipation::where([
                    'qs_survey_id' => $qsSurvey->id,
                    'participant_type' => EmployerContact::class,
                    'participant_id' => $contact->id,
                ])->first();

                $participationData = null;
                if ($existingParticipation) {
                    $participationData = [
                        'id' => $existingParticipation->id,
                        'status' => $existingParticipation->status,
                        'url_count' => $existingParticipation->surveyUrls()->count(),
                    ];
                }

                // Log email search (found employer contact)
                $this->activityLogger->logEmailSearchPerformed($qsSurvey, $email, true, 'employer');

                return response()->json([
                    'found' => true,
                    'source' => 'employer',
                    'employer_contact' => [
                        'id' => $contact->id,
                        'given_name' => $contact->given_name,
                        'family_name' => $contact->family_name,
                        'full_name' => $contact->full_name,
                        'email' => $email,
                        'employer_name' => $contact->employer?->name,
                        'employer_id' => $contact->employer_id,
                        'country' => $contact->country,
                        'status' => $contact->status,
                    ],
                    'existing_participation' => $participationData,
                ]);
            }

            // Not found in employer contacts
            $this->activityLogger->logEmailSearchPerformed($qsSurvey, $email, false);

            return response()->json([
                'found' => false,
                'source' => 'not_found',
                'message' => 'No employer contact found with this email',
            ]);
        }

        // =====================================================================
        // ACADEMIC SEARCH (default)
        // =====================================================================

        // Step 1: Search in academic_emails table
        $academicEmail = \App\Models\AcademicEmail::where('email', $email)
            ->with(['academic.university'])
            ->first();

        if ($academicEmail && $academicEmail->academic) {
            $academic = $academicEmail->academic;

            // Check if this academic already has participation in this survey
            $existingParticipation = QsSurveyParticipation::where([
                'qs_survey_id' => $qsSurvey->id,
                'participant_type' => Academic::class,
                'participant_id' => $academic->id,
            ])->first();

            $participationData = null;
            if ($existingParticipation) {
                $participationData = [
                    'id' => $existingParticipation->id,
                    'status' => $existingParticipation->status,
                    'url_count' => $existingParticipation->surveyUrls()->count(),
                ];
            }

            // Log email search (found in academic)
            $this->activityLogger->logEmailSearchPerformed($qsSurvey, $email, true, 'academic');

            return response()->json([
                'found' => true,
                'source' => 'academic',
                'academic' => [
                    'id' => $academic->id,
                    'given_name' => $academic->given_name,
                    'family_name' => $academic->family_name,
                    'full_name' => $academic->full_name,
                    'email' => $email,
                    'university_name' => $academic->university?->name,
                    'university_id' => $academic->university_id,
                    'department' => $academic->department,
                    'country' => $academic->country,
                    'job_title' => $academic->job_title,
                    'status' => $academic->status,
                ],
                'existing_participation' => $participationData,
            ]);
        }

        // Step 2: Search in legacy_survey_data table
        $legacyRecord = \App\Models\LegacySurveyData::where('email', $email)
            ->where('import_status', 'pending')
            ->first();

        if ($legacyRecord) {
            $similarUniversities = $legacyRecord->findSimilarUniversities();

            // Log email search (found in legacy)
            $this->activityLogger->logEmailSearchPerformed($qsSurvey, $email, true, 'legacy');

            return response()->json([
                'found' => true,
                'source' => 'legacy',
                'legacy' => [
                    'id' => $legacyRecord->id,
                    'given_name' => $legacyRecord->given_name,
                    'family_name' => $legacyRecord->family_name,
                    'full_name' => $legacyRecord->full_name,
                    'email' => $legacyRecord->email,
                    'university_name' => $legacyRecord->university_name,
                    'department' => $legacyRecord->department,
                    'country' => $legacyRecord->country,
                    'job_title' => $legacyRecord->job_title,
                ],
                'similar_universities' => $similarUniversities->map(function ($uni) {
                    return [
                        'id' => $uni->id,
                        'name' => $uni->name,
                        'country' => $uni->country,
                        'has_qs_ranking' => $uni->rankings_count > 0,
                    ];
                })->values()->toArray(),
            ]);
        }

        // Step 3: Not found
        // Log email search (not found)
        $this->activityLogger->logEmailSearchPerformed($qsSurvey, $email, false);

        return response()->json([
            'found' => false,
            'source' => 'not_found',
            'message' => 'No academic or legacy record found with this email',
        ]);
    }

    /**
     * Add survey link from email search.
     * Handles both existing academics and legacy data import.
     */
    public function addSurveyLinkFromSearch(Request $request, QsSurvey $qsSurvey)
    {
        $validated = $request->validate([
            'source' => 'required|in:academic,employer,legacy',
            'academic_id' => 'required_if:source,academic|nullable|exists:academics,id',
            'employer_contact_id' => 'required_if:source,employer|nullable|exists:employer_contacts,id',
            'legacy_id' => 'required_if:source,legacy|nullable|exists:legacy_survey_data,id',
            'university_action' => 'required_if:source,legacy|nullable|in:select,create',
            'university_id' => 'required_if:university_action,select|nullable|exists:universities,id',
            'university_name' => 'nullable|string|max:255',
            'url' => 'required|url|max:2048',
            'received_at' => 'nullable|date',
            'status' => 'nullable|in:active,broken,expired,used',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate URL
        $existingUrl = \App\Models\ParticipationSurveyUrl::where('url', $validated['url'])->first();
        if ($existingUrl) {
            $existingParticipation = $existingUrl->participation;
            $existingParticipant = $existingParticipation->participant;

            // Build error message based on participant type
            $errorMessage = 'This URL has already been added to:<br><br>';
            if ($existingParticipation->participant_type === Academic::class) {
                $errorMessage .= '<strong>Academic:</strong> ' . $existingParticipant->full_name . '<br>';
                $errorMessage .= '<strong>Email:</strong> ' . $existingParticipant->primary_email . '<br>';
                $errorMessage .= '<strong>University:</strong> ' . ($existingParticipant->university?->name ?? 'N/A') . '<br>';
            } else {
                $errorMessage .= '<strong>Employer Contact:</strong> ' . $existingParticipant->full_name . '<br>';
                $errorMessage .= '<strong>Email:</strong> ' . ($existingParticipant->email ?? 'N/A') . '<br>';
                $errorMessage .= '<strong>Employer:</strong> ' . ($existingParticipant->employer?->name ?? 'N/A') . '<br>';
            }
            $errorMessage .= '<strong>Added on:</strong> ' . ($existingUrl->received_at?->format('M d, Y') ?? 'N/A');

            return response()->json([
                'success' => false,
                'errors' => [
                    'url' => [$errorMessage]
                ]
            ], 422);
        }

        try {
            if ($validated['source'] === 'academic') {
                return $this->addUrlToExistingAcademic($qsSurvey, $validated);
            } elseif ($validated['source'] === 'employer') {
                return $this->addUrlToExistingEmployerContact($qsSurvey, $validated);
            } else {
                return $this->importLegacyAndAddUrl($qsSurvey, $validated);
            }
        } catch (\Exception $e) {
            Log::error('Error adding survey link', [
                'error' => $e->getMessage(),
                'survey_id' => $qsSurvey->id,
                'source' => $validated['source'],
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Add URL to an existing academic.
     */
    protected function addUrlToExistingAcademic(QsSurvey $qsSurvey, array $data)
    {
        $academic = Academic::with('university')->findOrFail($data['academic_id']);

        // Find or create participation
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $qsSurvey->id,
            'participant_type' => Academic::class,
            'participant_id' => $academic->id,
        ], [
            'status' => 'pending',
            'current_page' => 1,
        ]);

        // Get next sequence number
        $maxSequence = $participation->surveyUrls()->max('sequence') ?? 0;

        // Create survey URL
        $surveyUrl = $participation->surveyUrls()->create([
            'url' => $data['url'],
            'received_at' => $data['received_at'] ?? now()->toDateString(),
            'status' => $data['status'] ?? 'active',
            'notes' => $data['notes'] ?? null,
            'sequence' => $maxSequence + 1,
        ]);

        return response()->json([
            'success' => true,
            'source' => 'academic',
            'message' => 'Survey link added successfully',
            'academic' => [
                'id' => $academic->id,
                'full_name' => $academic->full_name,
                'email' => $academic->primary_email,
                'university_name' => $academic->university?->name,
                'department' => $academic->department,
                'country' => $academic->country,
                'job_title' => $academic->job_title,
            ],
            'participation_id' => $participation->id,
            'url_id' => $surveyUrl->id,
            'legacy_imported' => false,
            'university_created' => false,
        ]);
    }

    /**
     * Add URL to an existing employer contact.
     */
    protected function addUrlToExistingEmployerContact(QsSurvey $qsSurvey, array $data)
    {
        $contact = EmployerContact::with('employer')->findOrFail($data['employer_contact_id']);

        // Find or create participation
        $participation = QsSurveyParticipation::firstOrCreate([
            'qs_survey_id' => $qsSurvey->id,
            'participant_type' => EmployerContact::class,
            'participant_id' => $contact->id,
        ], [
            'status' => 'pending',
            'current_page' => 1,
        ]);

        // Get next sequence number
        $maxSequence = $participation->surveyUrls()->max('sequence') ?? 0;

        // Create survey URL
        $surveyUrl = $participation->surveyUrls()->create([
            'url' => $data['url'],
            'received_at' => $data['received_at'] ?? now()->toDateString(),
            'status' => $data['status'] ?? 'active',
            'notes' => $data['notes'] ?? null,
            'sequence' => $maxSequence + 1,
        ]);

        return response()->json([
            'success' => true,
            'source' => 'employer',
            'message' => 'Survey link added successfully',
            'employer_contact' => [
                'id' => $contact->id,
                'full_name' => $contact->full_name,
                'email' => $contact->email,
                'employer_name' => $contact->employer?->name,
                'country' => $contact->country,
            ],
            'participation_id' => $participation->id,
            'url_id' => $surveyUrl->id,
            'legacy_imported' => false,
        ]);
    }

    /**
     * Import legacy data and add URL.
     */
    protected function importLegacyAndAddUrl(QsSurvey $qsSurvey, array $data)
    {
        $legacyRecord = \App\Models\LegacySurveyData::findOrFail($data['legacy_id']);

        // Check if already imported
        if ($legacyRecord->import_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'This legacy record has already been imported',
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Handle university
            $university = null;
            $universityCreated = false;
            
            if ($data['university_action'] === 'select' && !empty($data['university_id'])) {
                $university = University::find($data['university_id']);
            } else {
                // Create new university
                $universityData = $legacyRecord->mapToUniversityData();
                if (!empty($data['university_name'])) {
                    $universityData['name'] = $data['university_name'];
                }
                $university = University::create($universityData);
                $universityCreated = true;
            }

            // Check if email already exists (safety check)
            $existingEmail = \App\Models\AcademicEmail::with('academic.university')->where('email', $legacyRecord->email)->first();
            $academicCreated = false;
            
            if ($existingEmail && $existingEmail->academic) {
                // Email already exists with valid academic, use the existing academic
                $academic = $existingEmail->academic;
                $academicEmail = $existingEmail;
                $universityCreated = false; // Don't count university as created since we're using existing academic
            } else {
                // Create new academic (either email doesn't exist, or email exists but academic is null/orphaned)
                $academicData = $legacyRecord->mapToAcademicData();
                if ($university) {
                    $academicData['university_id'] = $university->id;
                }
                $academic = Academic::create($academicData);
                $academicCreated = true;

                if (!$academic) {
                    throw new \Exception('Failed to create academic record');
                }

                // Handle email record
                if ($legacyRecord->email) {
                    if ($existingEmail) {
                        // Orphaned email exists, update it to point to new academic
                        $existingEmail->update([
                            'academic_id' => $academic->id,
                            'status' => 'active',
                        ]);
                        $academicEmail = $existingEmail;
                    } else {
                        // Create new email record
                        $academicEmail = \App\Models\AcademicEmail::create([
                            'academic_id' => $academic->id,
                            'email' => $legacyRecord->email,
                            'status' => 'active',
                        ]);
                    }
                } else {
                    $academicEmail = null;
                }
            }

            if (!$academic) {
                throw new \Exception('Academic record is null');
            }

            // Get or create QS Academic Survey for 2026 (legacy survey year)
            $lastYearSurvey = QsSurvey::where('type', 'academic')
                ->where('year', 2026)
                ->first();

            if (!$lastYearSurvey) {
                $lastYearSurvey = QsSurvey::create([
                    'name' => 'QS AR 2026',
                    'type' => 'academic',
                    'year' => 2026,
                    'status' => 'closed',
                    'description' => 'Legacy survey data from 2026 (automatically created during data import)',
                ]);
                
                Log::info("Created QS Survey for legacy data", ['survey_id' => $lastYearSurvey->id]);
            }

            // Create QS Survey Participation record for 2026 survey (showing they participated last year)
            // Only create if it doesn't already exist
            QsSurveyParticipation::firstOrCreate([
                'qs_survey_id' => $lastYearSurvey->id,
                'participant_type' => Academic::class,
                'participant_id' => $academic->id,
            ], [
                'academic_email_id' => $academicEmail?->id,
                'status' => 'completed',
                'current_page' => QsSurveyParticipation::ACADEMIC_TOTAL_PAGES,
                'notes' => 'Legacy data imported from 2026 survey via Add Survey Link feature',
                'started_at' => now()->subYear(),
                'completed_at' => now()->subYear(),
            ]);

            // Update legacy record
            $importNotes = $academicCreated
                ? 'Imported via Add Survey Link feature with 2026 survey participation'
                : 'Matched to existing academic via Add Survey Link feature (email already existed)';
                
            $legacyRecord->update([
                'import_status' => 'imported',
                'imported_to_academic_id' => $academic->id,
                'imported_at' => now(),
                'import_notes' => $importNotes,
            ]);

            // Create participation for CURRENT survey (the one they're adding the link to)
            $participation = QsSurveyParticipation::firstOrCreate([
                'qs_survey_id' => $qsSurvey->id,
                'participant_type' => Academic::class,
                'participant_id' => $academic->id,
            ], [
                'academic_email_id' => $academicEmail?->id,
                'status' => 'pending',
                'current_page' => 1,
                'notes' => 'Added via email search and legacy import',
            ]);

            if (!$participation) {
                throw new \Exception('Failed to create or retrieve participation record');
            }

            // Create survey URL for current survey
            // Get the next sequence number
            $maxSequence = $participation->surveyUrls()->max('sequence') ?? 0;
            
            $surveyUrl = $participation->surveyUrls()->create([
                'url' => $data['url'],
                'received_at' => $data['received_at'] ?? now()->toDateString(),
                'status' => $data['status'] ?? 'active',
                'notes' => $data['notes'] ?? null,
                'sequence' => $maxSequence + 1,
            ]);

            if (!$surveyUrl) {
                throw new \Exception('Failed to create survey URL');
            }

            // Log legacy data import
            $this->activityLogger->logLegacyDataImported(
                $qsSurvey,
                $legacyRecord->email,
                $academic->id,
                $universityCreated,
                $university?->id
            );

            DB::commit();

            $message = $academicCreated 
                ? 'Academic imported and survey link added successfully. Also added to 2026 survey for historical records.'
                : 'Survey link added successfully to existing academic. Also added to 2026 survey for historical records.';

            return response()->json([
                'success' => true,
                'source' => 'legacy',
                'message' => $message,
                'academic' => [
                    'id' => $academic->id,
                    'full_name' => $academic->full_name,
                    'email' => $academicEmail?->email ?? $legacyRecord->email,
                    'university_name' => $academic->university?->name ?? $university?->name,
                    'department' => $academic->department,
                    'country' => $academic->country,
                    'job_title' => $academic->job_title,
                ],
                'participation_id' => $participation->id,
                'url_id' => $surveyUrl->id,
                'legacy_imported' => $academicCreated,
                'university_created' => $universityCreated,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error importing legacy data and adding URL', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'legacy_id' => $legacyRecord->id,
                'survey_id' => $qsSurvey->id,
            ]);
            
            throw $e;
        }
    }

    // =========================================================================
    // SURVEY RESPONSES
    // =========================================================================

    /**
     * Display survey responses (completed participations).
     */
    public function responses(Request $request, QsSurvey $qsSurvey)
    {
        // Build query for participations with type-specific eager loading
        $query = $qsSurvey->participations()
            ->with([
                'participant' => function ($morphTo) {
                    $morphTo->morphWith([
                        Academic::class => ['university'],
                        EmployerContact::class => ['employer'],
                    ]);
                },
                'conductedBy',
                'responseSnapshots'
            ]);

        // Status filter - default to completed if not specified
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to showing only completed responses
            $query->where('status', 'completed');
        }

        // Search filter (name, email, or IP address)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                // Search by participant name
                $q->whereHas('participant', function($subQ) use ($search) {
                    $subQ->where('given_name', 'like', "%{$search}%")
                         ->orWhere('family_name', 'like', "%{$search}%")
                         // Search by emails (nested relationship)
                         ->orWhereHas('emails', function($emailQ) use ($search) {
                             $emailQ->where('email', 'like', "%{$search}%");
                         });
                })
                // Search by IP address
                ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('completed_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('completed_at', '<=', $request->date_to);
        }

        // Get paginated results
        $responses = $query->orderBy('completed_at', 'desc')->paginate(20);

        return view('qs-surveys.responses', compact('qsSurvey', 'responses'));
    }

    /**
     * Display survey activity log.
     */
    public function activityLog(Request $request, QsSurvey $qsSurvey)
    {
        // Build query for activity logs
        $query = \App\Models\SurveyActivityLog::forSurvey($qsSurvey->id)
            ->with(['user', 'participant']);

        // Filter by action category
        if ($request->filled('action_category') && $request->action_category !== 'all') {
            $query->byActionCategory($request->action_category);
        }

        // Filter by specific action
        if ($request->filled('action') && $request->action !== 'all') {
            $query->byAction($request->action);
        }

        // Filter by user
        if ($request->filled('user_id') && $request->user_id !== 'all') {
            $query->byUser($request->user_id);
        }

        // Filter by participant
        if ($request->filled('participant_id')) {
            $query->where('participant_id', $request->participant_id);
        }

        // Filter by date range
        if ($request->filled('date_from') || $request->filled('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        }

        // Search in description/metadata
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Get paginated results
        $logs = $query->orderBy('created_at', 'desc')->paginate(25);

        // Get filter options
        $users = \App\Models\User::whereIn('id', function($q) use ($qsSurvey) {
            $q->select('user_id')
              ->from('survey_activity_logs')
              ->where('qs_survey_id', $qsSurvey->id)
              ->whereNotNull('user_id')
              ->distinct();
        })->orderBy('name')->get();

        $actionCategories = [
            'all' => 'All Actions',
            'survey_management' => 'Survey Management',
            'participant_management' => 'Participant Management',
            'url_management' => 'URL Management',
            'survey_execution' => 'Survey Execution',
            'email_legacy' => 'Email Search & Legacy Import',
        ];

        // Get unique actions for this survey
        $actions = \App\Models\SurveyActivityLog::forSurvey($qsSurvey->id)
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action', 'action')
            ->toArray();

        return view('qs-surveys.activity-log', compact(
            'qsSurvey',
            'logs',
            'users',
            'actionCategories',
            'actions'
        ));
    }

    /**
     * Get detailed response data for a specific participation (AJAX).
     */
    public function getResponseDetails(QsSurvey $qsSurvey, QsSurveyParticipation $participation)
    {
        // Verify participation belongs to this survey
        if ($participation->qs_survey_id !== $qsSurvey->id) {
            return response()->json(['error' => 'Invalid participation'], 404);
        }

        // Load all relationships with type-specific eager loading
        $participation->load([
            'participant' => function ($morphTo) {
                $morphTo->morphWith([
                    Academic::class => ['university', 'emails'],
                    EmployerContact::class => ['employer', 'emails'],
                ]);
            },
            'conductedBy',
            'responseSnapshots.universityVotes.university',
            'responseSnapshots.displayedUniversities.university',
            'responseSnapshots.socialResponses',
            'responseSnapshots.submittedBy'
        ]);

        $academic = $participation->participant;

        // Format overview data
        $overview = [
            'academic_name' => $academic->full_name,
            'academic_email' => $academic->primary_email,
            'university' => $academic->university?->name,
            'country' => $academic->country,
            'completed_at' => $participation->completed_at?->format('M d, Y h:i A'),
            'started_at' => $participation->started_at?->format('M d, Y h:i A'),
            'total_duration' => $this->formatDuration($participation->total_duration_seconds),
            'ip_address' => $participation->ip_address,
            'device_type' => ucfirst($participation->device_type ?? 'unknown'),
            'user_agent' => $participation->user_agent,
            'conducted_by' => $participation->conductedBy?->name ?? 'System',
            'session_id' => $participation->session_id,
        ];

        // Format voting data
        $votes = [
            'broad_subject' => [],
            'specific_subject' => [],
            'business_school' => [],
        ];

        foreach ($participation->responseSnapshots as $snapshot) {
            foreach ($snapshot->universityVotes as $vote) {
                $voteData = [
                    'university' => $vote->university_name,
                    'country' => $vote->university_country,
                    'type' => $vote->vote_type,
                    'is_spotlight' => $vote->is_spotlight,
                    'position' => $vote->display_position,
                ];

                $votes[$vote->vote_category][] = $voteData;
            }
        }

        // Format academic profile snapshot
        $snapshot = $participation->responseSnapshots()->votingPages()->first();
        $academicProfile = $snapshot?->academic_snapshot ?? [];

        // Format system audit data
        $systemAudit = [];
        foreach ($participation->responseSnapshots as $snapshot) {
            $systemAudit[] = [
                'page' => $snapshot->page_number,
                'type' => $snapshot->snapshot_type,
                'submitted_by' => $snapshot->submittedBy?->name ?? 'System',
                'submitted_by_type' => ucfirst(str_replace('_', ' ', $snapshot->submitted_by_type ?? 'unknown')),
                'ip_address' => $snapshot->ip_address,
                'device_type' => ucfirst($snapshot->device_type ?? 'unknown'),
                'session_id' => $snapshot->session_id,
                'created_at' => $snapshot->created_at?->format('M d, Y h:i A'),
            ];
        }

        // Format timing data
        $timing = [
            'survey_start' => $participation->started_at?->format('M d, Y h:i A'),
            'survey_completion' => $participation->completed_at?->format('M d, Y h:i A'),
            'total_duration' => $this->formatDuration($participation->total_duration_seconds),
            'pages' => [],
        ];

        foreach ($participation->responseSnapshots as $snapshot) {
            $timing['pages'][] = [
                'page_number' => $snapshot->page_number,
                'snapshot_type' => ucfirst(str_replace('_', ' ', $snapshot->snapshot_type)),
                'started_at' => $snapshot->page_started_at?->format('h:i A'),
                'submitted_at' => $snapshot->page_submitted_at?->format('h:i A'),
                'duration' => $this->formatDuration($snapshot->page_duration_seconds),
            ];
        }

        return response()->json([
            'overview' => $overview,
            'votes' => $votes,
            'academic_profile' => $academicProfile,
            'system_audit' => $systemAudit,
            'timing' => $timing,
        ]);
    }

    /**
     * Format duration in seconds to HH:MM:SS or human-readable format.
     */
    protected function formatDuration(?int $seconds): string
    {
        if ($seconds === null) {
            return 'N/A';
        }

        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%02d:%02d:%02d', $hours, $minutes, $secs);
        }
        
        return sprintf('%02d:%02d', $minutes, $secs);
    }

    /**
     * Capture system audit data from the request.
     *
     * @param Request $request
     * @return array
     */
    protected function captureSystemAuditData(Request $request): array
    {
        return [
            'conducted_by_user_id' => auth()->id(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => $this->detectDeviceType($request->userAgent()),
            'session_id' => $request->session()->getId(),
            'browser_language' => $request->getPreferredLanguage(),
            'timezone' => config('app.timezone'),
        ];
    }

    /**
     * Detect device type from user agent string.
     *
     * @param string|null $userAgent
     * @return string
     */
    protected function detectDeviceType(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }
        
        $userAgent = strtolower($userAgent);
        
        // Check for mobile devices
        $mobileKeywords = ['mobile', 'android', 'iphone', 'ipod', 'blackberry', 'windows phone'];
        foreach ($mobileKeywords as $keyword) {
            if (str_contains($userAgent, $keyword)) {
                return 'mobile';
            }
        }
        
        // Check for tablets
        $tabletKeywords = ['ipad', 'tablet', 'kindle', 'playbook', 'nexus 7', 'nexus 10'];
        foreach ($tabletKeywords as $keyword) {
            if (str_contains($userAgent, $keyword)) {
                return 'tablet';
            }
        }
        
        // Default to desktop
        return 'desktop';
    }

    /**
     * Display email statistics for the survey.
     */
    public function emailStatistics(Request $request, QsSurvey $qsSurvey)
    {
        // Get all unique academic emails used in this survey
        $participations = $qsSurvey->participations()
            ->whereNotNull('academic_email_id')
            ->pluck('academic_email_id')
            ->unique();
        
        $academicEmails = \App\Models\AcademicEmail::whereIn('id', $participations)
            ->get();

        // Free email providers list (based on actual database analysis)
        $freeProviders = [
            'gmail.com',
            'googlemail.com',
            'yahoo.com',
            'yahoo.co.uk',
            'yahoo.co.jp',
            'yahoo.fr',
            'yahoo.de',
            'yahoo.it',
            'yahoo.es',
            'yahoo.in',
            'ymail.com',
            'rocketmail.com',
            'outlook.com',
            'outlook.co.uk',
            'outlook.fr',
            'outlook.de',
            'hotmail.com',
            'hotmail.co.uk',
            'hotmail.fr',
            'hotmail.de',
            'hotmail.it',
            'hotmail.es',
            'live.com',
            'live.co.uk',
            'msn.com',
            'aol.com',
            'aol.co.uk',
            'aol.fr',
            'aol.de',
            'protonmail.com',
            'proton.me',
            'protonmail.ch',
            'icloud.com',
            'me.com',
            'mac.com',
            'mail.com',
            'email.com',
            'yandex.com',
            'yandex.ru',
            'zoho.com',
            'gmx.com',
            'gmx.de',
            'gmx.co.uk',
            'rediffmail.com',
            'inbox.com',
            'fastmail.com',
            'tutanota.com',
            'tutanota.de',
            'mail.ru',
            'qq.com',
            '163.com',
            '126.com',
            'sina.com',
            'sohu.com',
        ];

        // Group emails by domain
        $providerStats = [];
        $freeEmailCount = 0;
        $universityEmailCount = 0;

        foreach ($academicEmails as $email) {
            $domain = strtolower(substr(strrchr($email->email, '@'), 1));
            $isFree = false;

            // Check if it's a free email provider
            foreach ($freeProviders as $provider) {
                if ($domain === $provider || str_ends_with($domain, '.' . $provider)) {
                    $isFree = true;
                    break;
                }
            }

            if ($isFree) {
                $freeEmailCount++;
                // Use the actual domain name (e.g., 'gmail.com', 'mail.com')
                if (!isset($providerStats[$domain])) {
                    $providerStats[$domain] = 0;
                }
                $providerStats[$domain]++;
            } else {
                $universityEmailCount++;
            }
        }

        // Sort providers by count (descending)
        arsort($providerStats);

        $stats = [
            'free_email_count' => $freeEmailCount,
            'university_email_count' => $universityEmailCount,
            'total_emails' => $academicEmails->count(),
            'provider_stats' => $providerStats,
        ];

        return view('qs-surveys.email-statistics', compact(
            'qsSurvey',
            'stats'
        ));
    }

    /**
     * Display university analytics for the survey.
     */
    public function universityAnalytics(Request $request, QsSurvey $qsSurvey)
    {
        // Handle persistent country filter in session
        $sessionKey = "survey_{$qsSurvey->id}_university_country_filter";
        
        // Reset filters if requested
        if ($request->has('clear_filters')) {
            $request->session()->forget($sessionKey);
            $request->session()->save();
            return redirect()->route('qs-surveys.analytics.universities', $qsSurvey);
        }
        
        // Handle persistent filters - only update if explicitly in query string
        if ($request->query->has('country')) {
            $value = $request->query('country');
            if (empty($value)) {
                $request->session()->forget($sessionKey);
            } else {
                $request->session()->put($sessionKey, $value);
            }
            $request->session()->save();
        } elseif ($request->session()->has($sessionKey)) {
            // Inject from session into request query
            $request->query->set('country', $request->session()->get($sessionKey));
        }

        // Retrieve value from request (which now contains session value)
        $country = $request->query('country');

        // Get breakdown of universities participating in this survey
        $query = DB::table('qs_survey_participations')
            ->where('qs_survey_id', $qsSurvey->id)
            ->where('participant_type', Academic::class)
            ->join('academics', 'qs_survey_participations.participant_id', '=', 'academics.id')
            ->join('universities', 'academics.university_id', '=', 'universities.id')
            ->select(
                'universities.id',
                'universities.name',
                'universities.country',
                'universities.city',
                'universities.type',
                DB::raw('count(*) as participant_count'),
                DB::raw('sum(case when qs_survey_participations.status = "completed" then 1 else 0 end) as completed_count'),
                DB::raw('sum(case when qs_survey_participations.status = "in_progress" then 1 else 0 end) as in_progress_count'),
                DB::raw('sum(case when qs_survey_participations.status = "pending" then 1 else 0 end) as pending_count')
            )
            ->groupBy('universities.id', 'universities.name', 'universities.country', 'universities.city', 'universities.type');

        // Apply country filter if provided
        if (!empty($country)) {
            $query->where('universities.country', $country);
        }

        $universityStats = $query->orderBy('participant_count', 'desc')->get();

        // Get unique countries for filter
        $countries = DB::table('qs_survey_participations')
            ->where('qs_survey_id', $qsSurvey->id)
            ->where('participant_type', Academic::class)
            ->join('academics', 'qs_survey_participations.participant_id', '=', 'academics.id')
            ->join('universities', 'academics.university_id', '=', 'universities.id')
            ->whereNotNull('universities.country')
            ->distinct()
            ->orderBy('universities.country')
            ->pluck('universities.country');

        return view('qs-surveys.analytics.universities', compact('qsSurvey', 'universityStats', 'countries', 'country'));
    }
}

