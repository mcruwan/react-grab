<?php

namespace App\Http\Controllers;

use App\Models\Employer;
use App\Models\EmployerContact;
use App\Models\QsSurvey;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class EmployerController extends Controller
{
    /**
     * Display a listing of employers with filtering.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $sessionPrefix = 'employers_index_';
        $filterKeys = ['search', 'status', 'country', 'size', 'surveys', 'no_survey', 'sort', 'direction', 'per_page'];

        // Reset filters if requested
        if ($request->has('clear_filters')) {
            foreach ($filterKeys as $key) {
                session()->forget($sessionPrefix . $key);
            }
            session()->save();
            return redirect()->route('employers.index');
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
        $countryFilter = $request->query('country', 'all');
        $sizeFilter = $request->query('size', 'all');
        $surveys = $request->query('surveys', []);
        if (!is_array($surveys)) {
            $surveys = [];
        }
        $noSurvey = $request->query('no_survey') === '1';
        $sortField = $request->query('sort', 'name');
        $sortDirection = $request->query('direction', 'asc');
        $perPage = (int) $request->query('per_page', 25);

        // Validate sort field
        $allowedSortFields = ['name', 'country', 'organization_size', 'status', 'created_at', 'contacts_count'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'name';
        }

        $query = Employer::query()->withCount('contacts');

        // Apply search
        if (!empty($search)) {
            $query->search($search);
        }

        // Apply status filter
        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        // Apply country filter
        if ($countryFilter !== 'all') {
            $query->where('country', $countryFilter);
        }

        // Apply size filter
        if ($sizeFilter !== 'all') {
            $query->where('organization_size', $sizeFilter);
        }

        // Apply survey participation filter
        if ($noSurvey) {
            // Filter employers NOT in any survey (via their contacts)
            $query->whereDoesntHave('contacts.qsSurveyParticipations');
        } elseif (!empty($surveys)) {
            $query->whereHas('contacts.qsSurveyParticipations', function ($q) use ($surveys) {
                $q->whereIn('qs_survey_id', $surveys);
            });
        }

        // Apply sorting
        $query->orderBy($sortField, $sortDirection);

        $employers = $query->paginate($perPage)->withQueryString();

        // Get filter options
        $countries = Employer::distinct('country')
            ->whereNotNull('country')
            ->pluck('country')
            ->sort()
            ->values();

        $sizes = config('employer_options.sizes', []);

        // Fetch QS Surveys for filter
        $qsSurveys = QsSurvey::orderBy('year', 'desc')->orderBy('name')->get();

        // Calculate analytics counts
        $activeEmployersCount = Employer::where('status', 'active')->count();
        $totalContactsCount = EmployerContact::count();
        $employersWithContactsCount = Employer::whereHas('contacts')->count();

        return view('employers.index', compact(
            'employers',
            'search',
            'statusFilter',
            'countryFilter',
            'sizeFilter',
            'surveys',
            'noSurvey',
            'countries',
            'sizes',
            'qsSurveys',
            'sortField',
            'sortDirection',
            'perPage',
            'activeEmployersCount',
            'totalContactsCount',
            'employersWithContactsCount'
        ));
    }

    /**
     * Show the form for creating a new employer.
     */
    public function create(): View
    {
        return view('employers.create');
    }

    /**
     * Store a newly created employer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'organization_size' => 'nullable|string|in:' . implode(',', array_keys(config('employer_options.sizes', []))),
            'main_industry' => 'nullable|string|in:' . implode(',', array_keys(config('employer_options.industries', []))),
            'country' => 'nullable|string|max:2',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:active,inactive',
        ]);

        $employer = Employer::create($validated);

        return redirect()
            ->route('employers.show', $employer)
            ->with('success', 'Employer created successfully.');
    }

    /**
     * Display the specified employer.
     */
    public function show(Request $request, Employer $employer): View
    {
        $search = $request->query('search');
        $statusFilter = $request->query('status', 'all');

        $contactsQuery = $employer->contacts()
            ->withCount('emails')
            ->orderBy('family_name')
            ->orderBy('given_name');

        if (!empty($search)) {
            $contactsQuery->where(function ($q) use ($search) {
                $q->where('given_name', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($statusFilter !== 'all') {
            $contactsQuery->where('status', $statusFilter);
        }

        $contacts = $contactsQuery->paginate(25)->withQueryString();

        return view('employers.show', compact('employer', 'contacts', 'search', 'statusFilter'));
    }

    /**
     * Show the form for editing the specified employer.
     */
    public function edit(Employer $employer): View
    {
        return view('employers.edit', compact('employer'));
    }

    /**
     * Show delete confirmation page.
     */
    public function confirmDelete(Employer $employer): View
    {
        return view('employers.confirm-delete', compact('employer'));
    }

    /**
     * Update the specified employer.
     */
    public function update(Request $request, Employer $employer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'organization_size' => 'nullable|string|in:' . implode(',', array_keys(config('employer_options.sizes', []))),
            'main_industry' => 'nullable|string|in:' . implode(',', array_keys(config('employer_options.industries', []))),
            'country' => 'nullable|string|max:2',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:active,inactive',
        ]);

        $employer->update($validated);

        return redirect()
            ->route('employers.show', $employer)
            ->with('success', 'Employer updated successfully.');
    }

    /**
     * Remove the specified employer.
     */
    public function destroy(Request $request, Employer $employer): RedirectResponse
    {
        // Validate that the user typed the correct name
        $request->validate([
            'confirm_name' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($employer) {
                    if ($value !== $employer->name) {
                        $fail('The employer name you entered does not match. Please type exactly: "' . $employer->name . '"');
                    }
                },
            ],
        ]);

        $employerName = $employer->name;
        $employer->delete();

        return redirect()
            ->route('employers.index')
            ->with('success', "Employer \"{$employerName}\" and all associated data have been permanently deleted.");
    }

    /**
     * API: Search employers for autocomplete.
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->input('q', '');

        $employers = Employer::active()
            ->search($search)
            ->limit(20)
            ->get(['id', 'name', 'country']);

        return response()->json($employers);
    }

    /**
     * Quick view employer details for modal.
     */
    public function quickView(Employer $employer): JsonResponse
    {
        $employer->loadCount(['contacts', 'activeContacts']);

        return response()->json([
            'employer' => [
                'id' => $employer->id,
                'name' => $employer->name,
                'website_url' => $employer->website_url,
                'organization_size' => $employer->organization_size,
                'size_label' => $employer->size_label,
                'country' => $employer->country,
                'country_label' => $employer->country_label,
                'status' => $employer->status,
                'notes' => $employer->notes,
                'source_recruitment_method' => $employer->source_recruitment_method,
                'contacts_count' => $employer->contacts_count,
                'active_contacts_count' => $employer->active_contacts_count,
                'created_at' => $employer->created_at,
                'updated_at' => $employer->updated_at,
            ],
        ]);
    }
}
