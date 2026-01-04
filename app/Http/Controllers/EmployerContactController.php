<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Models\EmployerContact;
use App\Models\EmployerContactEmail;
use App\Models\QsSurvey;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class EmployerContactController extends Controller
{
    /**
     * Display a listing of employer contacts.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $sessionPrefix = 'employer_contacts_index_';
        $filterKeys = ['search', 'status', 'employer_id', 'country', 'hiring_decision_levels', 'surveys', 'no_survey', 'sort', 'direction', 'per_page'];

        // Reset filters if requested
        if ($request->has('clear_filters')) {
            foreach ($filterKeys as $key) {
                session()->forget($sessionPrefix . $key);
            }
            session()->save();
            return redirect()->route('employer-contacts.index');
        }

        // Handle persistent filters in session
        foreach ($filterKeys as $key) {
            if ($request->query->has($key)) {
                $value = $request->query($key);
                if ($value === '' || $value === null || (is_array($value) && empty($value))) {
                    session()->forget($sessionPrefix . $key);
                } else {
                    session([$sessionPrefix . $key => $value]);
                }
            } elseif (session()->has($sessionPrefix . $key)) {
                $request->query->set($key, session($sessionPrefix . $key));
            }
        }
        session()->save();

        // Get values from request
        $search = $request->query('search');
        $statusFilter = $request->query('status', 'all');
        $employerFilter = $request->query('employer_id', 'all');
        $countryFilter = $request->query('country', 'all');
        $hiringDecisionLevels = $request->query('hiring_decision_levels', []);
        if (!is_array($hiringDecisionLevels)) {
            $hiringDecisionLevels = [];
        }
        $surveys = $request->query('surveys', []);
        if (!is_array($surveys)) {
            $surveys = [];
        }
        $noSurvey = $request->query('no_survey') === '1';
        $sortField = $request->query('sort', 'family_name');
        $sortDirection = $request->query('direction', 'asc');
        $perPage = (int) $request->query('per_page', 25);

        // Validate sort field
        $allowedSortFields = ['given_name', 'family_name', 'email', 'country', 'status', 'created_at'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'family_name';
        }

        $query = EmployerContact::query()
            ->with(['employer', 'emails']);

        // Apply search
        if (!empty($search)) {
            $query->search($search);
        }

        // Apply status filter
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        // Apply employer filter
        if ($employerFilter !== 'all') {
            $query->where('employer_id', $employerFilter);
        }

        // Apply country filter
        if ($countryFilter !== 'all') {
            $query->where('country', $countryFilter);
        }

        // Apply hiring decision levels filter (JSON array field)
        if (!empty($hiringDecisionLevels)) {
            $query->where(function ($q) use ($hiringDecisionLevels) {
                foreach ($hiringDecisionLevels as $level) {
                    $q->orWhereJsonContains('hiring_decision_levels', $level);
                }
            });
        }

        // Apply survey participation filter
        if ($noSurvey) {
            // Filter contacts NOT in any survey
            $query->whereDoesntHave('qsSurveyParticipations');
        } elseif (!empty($surveys)) {
            $query->whereHas('qsSurveyParticipations', function ($q) use ($surveys) {
                $q->whereIn('qs_survey_id', $surveys);
            });
        }

        // Apply sorting
        $query->orderBy($sortField, $sortDirection);

        $contacts = $query->paginate($perPage)->withQueryString();

        // Get filter options
        $employers = Employer::active()->orderBy('name')->get(['id', 'name']);

        $countries = EmployerContact::distinct('country')
            ->whereNotNull('country')
            ->pluck('country')
            ->sort()
            ->values();

        // Fetch QS Surveys for filter
        $qsSurveys = QsSurvey::orderBy('year', 'desc')->orderBy('name')->get();

        // Get hiring decision levels options
        $hiringDecisionLevelOptions = config('employer_options.hiring_decision_levels', []);

        // Calculate analytics counts
        $activeContactsCount = EmployerContact::where('status', 'active')->count();
        $verifiedContactsCount = EmployerContact::where('consent_status', 'granted')->count();
        $surveyParticipantCount = EmployerContact::whereHas('qsSurveyParticipations')->count();

        // Get selected employer name for active filters display
        $selectedEmployerName = null;
        if ($employerFilter !== 'all') {
            $selectedEmployer = $employers->firstWhere('id', (int) $employerFilter);
            $selectedEmployerName = $selectedEmployer?->name;
        }

        return view('employer-contacts.index', compact(
            'contacts',
            'search',
            'statusFilter',
            'employerFilter',
            'countryFilter',
            'hiringDecisionLevels',
            'surveys',
            'noSurvey',
            'employers',
            'countries',
            'qsSurveys',
            'hiringDecisionLevelOptions',
            'sortField',
            'sortDirection',
            'perPage',
            'activeContactsCount',
            'verifiedContactsCount',
            'surveyParticipantCount',
            'selectedEmployerName'
        ));
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create(Request $request): View
    {
        $employer = null;
        if ($request->has('employer_id')) {
            $employer = Employer::find($request->employer_id);
        }

        $employers = Employer::active()->orderBy('name')->get();

        return view('employer-contacts.create', compact('employer', 'employers'));
    }

    /**
     * Store a newly created contact.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateContact($request);

        $contact = EmployerContact::create($validated);

        // Create primary email if provided
        if (!empty($validated['email'])) {
            $contact->emails()->create([
                'email' => $validated['email'],
                'status' => 'active',
            ]);
        }

        return redirect()
            ->route('employer-contacts.show', $contact)
            ->with('success', 'Employer contact created successfully.');
    }

    /**
     * Display the specified contact.
     */
    public function show(EmployerContact $employerContact): View
    {
        $employerContact->load([
            'employer',
            'emails',
            'graduatedFromUniversity',
            'qsSurveyParticipations.survey',
        ]);

        return view('employer-contacts.show', ['contact' => $employerContact]);
    }

    /**
     * Show the form for editing the specified contact.
     */
    public function edit(EmployerContact $employerContact): View
    {
        $employers = Employer::active()->orderBy('name')->get();

        return view('employer-contacts.edit', [
            'contact' => $employerContact,
            'employers' => $employers,
        ]);
    }

    /**
     * Update the specified contact.
     */
    public function update(Request $request, EmployerContact $employerContact): RedirectResponse
    {
        $validated = $this->validateContact($request, $employerContact);

        $employerContact->update($validated);

        return redirect()
            ->route('employer-contacts.show', $employerContact)
            ->with('success', 'Employer contact updated successfully.');
    }

    /**
     * Show confirmation page for deleting a contact.
     */
    public function confirmDelete(EmployerContact $employerContact): View
    {
        return view('employer-contacts.confirm-delete', ['contact' => $employerContact]);
    }

    /**
     * Remove the specified contact.
     */
    public function destroy(Request $request, EmployerContact $employerContact): RedirectResponse
    {
        // Server-side validation: require name confirmation
        $request->validate([
            'confirm_name' => 'required|string',
        ]);

        if ($request->confirm_name !== $employerContact->full_name) {
            return back()
                ->withInput()
                ->withErrors(['confirm_name' => 'The name you entered does not match. Please type the exact name: ' . $employerContact->full_name]);
        }

        $employerContact->delete();

        return redirect()
            ->route('employer-contacts.index')
            ->with('success', 'Employer contact deleted successfully.');
    }

    /**
     * Add email to contact.
     */
    public function addEmail(Request $request, EmployerContact $employerContact): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:employer_contact_emails,email',
        ]);

        // Also check if email exists in main employer_contacts table
        $existsInContacts = EmployerContact::where('email', $validated['email'])->exists();
        if ($existsInContacts) {
            return back()->withErrors(['email' => 'This email is already in use by another contact.']);
        }

        // Check for duplicate within this contact
        $exists = $employerContact->emails()->where('email', $validated['email'])->exists();
        if ($exists) {
            return back()->withErrors(['email' => 'This email already exists for this contact.']);
        }

        $employerContact->emails()->create([
            'email' => $validated['email'],
            'status' => 'active',
        ]);

        // Update primary email if this is the first
        if (!$employerContact->email) {
            $employerContact->update(['email' => $validated['email']]);
        }

        return back()->with('success', 'Email added successfully.');
    }

    /**
     * Remove email from contact.
     */
    public function removeEmail(EmployerContact $employerContact, EmployerContactEmail $email): RedirectResponse
    {
        if ($email->employer_contact_id !== $employerContact->id) {
            abort(404);
        }

        $removedEmail = $email->email;
        $email->delete();

        // Update primary email if needed
        if ($employerContact->email === $removedEmail) {
            $newPrimary = $employerContact->emails()->where('status', 'active')->first();
            $employerContact->update(['email' => $newPrimary?->email]);
        }

        return back()->with('success', 'Email removed successfully.');
    }

    /**
     * Set email as primary.
     */
    public function setPrimaryEmail(EmployerContact $employerContact, EmployerContactEmail $email): RedirectResponse
    {
        if ($email->employer_contact_id !== $employerContact->id) {
            abort(404);
        }

        $employerContact->update(['email' => $email->email]);

        return back()->with('success', 'Primary email updated.');
    }

    /**
     * Restore soft-deleted contact.
     */
    public function restore(int $id): RedirectResponse
    {
        $contact = EmployerContact::onlyTrashed()->findOrFail($id);
        $contact->restore();

        return redirect()
            ->route('employer-contacts.show', $contact)
            ->with('success', 'Employer contact restored successfully.');
    }

    /**
     * API: Search contacts.
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->input('q', '');

        $contacts = EmployerContact::active()
            ->with('employer:id,name')
            ->search($search)
            ->limit(20)
            ->get(['id', 'given_name', 'family_name', 'email', 'employer_id']);

        return response()->json($contacts->map(fn($c) => [
            'id' => $c->id,
            'name' => $c->full_name,
            'email' => $c->email,
            'employer' => $c->employer?->name,
        ]));
    }

    /**
     * Quick view contact details for modal.
     */
    public function quickView(EmployerContact $employerContact): JsonResponse
    {
        $employerContact->load(['employer', 'emails', 'graduatedFromUniversity']);

        return response()->json([
            'contact' => [
                'id' => $employerContact->id,
                'given_name' => $employerContact->given_name,
                'family_name' => $employerContact->family_name,
                'full_name' => $employerContact->full_name,
                'email' => $employerContact->email,
                'linkedin_url' => $employerContact->linkedin_url,
                'country' => $employerContact->country,
                'country_label' => $employerContact->country_label,
                'state_province' => $employerContact->state_province,
                'gender' => $employerContact->gender,
                'highest_education' => $employerContact->highest_education,
                'masters_graduation_timing' => $employerContact->masters_graduation_timing,
                'manages_staff' => $employerContact->manages_staff,
                'hiring_decision_levels' => $employerContact->hiring_decision_levels,
                'recruitment_regions' => $employerContact->recruitment_regions,
                'graduate_business_programs' => $employerContact->graduate_business_programs,
                'preferred_disciplines' => $employerContact->preferred_disciplines,
                'engineering_specializations' => $employerContact->engineering_specializations,
                'performing_arts_fields' => $employerContact->performing_arts_fields,
                'art_design_fields' => $employerContact->art_design_fields,
                'computer_science_specializations' => $employerContact->computer_science_specializations,
                'business_admin_fields' => $employerContact->business_admin_fields,
                'hiring_functions' => $employerContact->hiring_functions,
                'occupational_categories' => $employerContact->occupational_categories,
                'values_international_experience' => $employerContact->values_international_experience,
                'contact_preferences' => $employerContact->contact_preferences,
                'status' => $employerContact->status,
                'consent_status' => $employerContact->consent_status,
                'notes' => $employerContact->notes,
                'source_recruitment_method' => $employerContact->source_recruitment_method,
                'employer' => $employerContact->employer ? [
                    'id' => $employerContact->employer->id,
                    'name' => $employerContact->employer->name,
                    'country_label' => $employerContact->employer->country_label,
                ] : null,
                'emails' => $employerContact->emails->map(fn($e) => [
                    'id' => $e->id,
                    'email' => $e->email,
                    'status' => $e->status,
                ])->toArray(),
                'graduated_from_university' => $employerContact->graduatedFromUniversity ? [
                    'id' => $employerContact->graduatedFromUniversity->id,
                    'name' => $employerContact->graduatedFromUniversity->name,
                ] : null,
                'created_at' => $employerContact->created_at,
                'updated_at' => $employerContact->updated_at,
            ],
        ]);
    }

    /**
     * Validate contact data.
     */
    protected function validateContact(Request $request, ?EmployerContact $contact = null): array
    {
        // Build email validation rule with unique constraint
        $emailRules = ['nullable', 'email', 'max:255'];
        
        if ($request->filled('email')) {
            // Check uniqueness, but ignore the current contact if updating
            $uniqueRule = 'unique:employer_contacts,email';
            if ($contact) {
                $uniqueRule .= ',' . $contact->id;
            }
            $emailRules[] = $uniqueRule;
        }

        return $request->validate([
            'employer_id' => 'required|exists:employers,id',
            'given_name' => 'required|string|max:255',
            'family_name' => 'required|string|max:255',
            'email' => $emailRules,
            'linkedin_url' => 'nullable|url|max:255',
            'country' => 'nullable|string|max:2',
            'state_province' => 'nullable|string|max:255',
            'gender' => 'nullable|string',
            'role_category' => 'nullable|string',
            'highest_education' => 'nullable|string',
            'graduated_from_university_id' => 'nullable|exists:universities,id',
            'masters_graduation_timing' => 'nullable|string',
            'manages_staff' => 'nullable|boolean',
            'hiring_decision_levels' => 'nullable|array',
            'recruitment_regions' => 'nullable|array',
            'graduate_business_programs' => 'nullable|array',
            'preferred_disciplines' => 'nullable|array',
            'engineering_specializations' => 'nullable|array',
            'performing_arts_fields' => 'nullable|array',
            'art_design_fields' => 'nullable|array',
            'computer_science_specializations' => 'nullable|array',
            'business_admin_fields' => 'nullable|array',
            'hiring_functions' => 'nullable|array',
            'occupational_categories' => 'nullable|array',
            'values_international_experience' => 'nullable|boolean',
            'contact_preferences' => 'nullable|array',
            'status' => 'required|string|in:active,inactive,do_not_contact',
            'consent_status' => 'nullable|string|in:pending,granted,denied,withdrawn',
            'notes' => 'nullable|string',
        ]);
    }
}
