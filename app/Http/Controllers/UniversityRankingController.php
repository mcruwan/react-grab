<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\UniversityRanking;
use App\Models\RankingProvider;
use Illuminate\Http\Request;

class UniversityRankingController extends Controller
{
    /**
     * Display all rankings for a university.
     */
    public function index(University $university)
    {
        // Load rankings with provider, grouped by provider
        $rankings = $university->rankings()
            ->with('provider')
            ->latestFirst()
            ->get()
            ->groupBy('ranking_provider_id');
        
        // Get all active providers for filtering
        $providers = RankingProvider::active()->ordered()->get();
        
        return view('universities.rankings.index', compact('university', 'rankings', 'providers'));
    }

    /**
     * Show the form for creating a new ranking.
     */
    public function create(University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.edit.rankings', $university)
                ->with('error', 'You do not have permission to add rankings. View-only access.');
        }

        $providers = RankingProvider::active()->ordered()->get();
        
        return view('universities.rankings.create', compact('university', 'providers'));
    }

    /**
     * Store a newly created ranking.
     */
    public function store(Request $request, University $university)
    {
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.edit.rankings', $university)
                ->with('error', 'You do not have permission to add rankings. View-only access.');
        }

        // Check if this is placeholder mode (just marking as ranked)
        $isPlaceholder = $request->boolean('is_placeholder');

        $validated = $request->validate(
            UniversityRanking::validationRules($university->id, $request->ranking_provider_id, null, $isPlaceholder)
        );

        $validated['university_id'] = $university->id;

        // Process metrics data from individual form fields
        $provider = RankingProvider::findOrFail($request->ranking_provider_id);
        $metricsData = [];
        
        if ($provider->metrics_config && !$isPlaceholder) {
            foreach ($provider->metrics_config as $metric) {
                $fieldName = $metric['field_name'];
                if ($request->has("metric_{$fieldName}") && $request->input("metric_{$fieldName}") !== null) {
                    $metricsData[$fieldName] = $request->input("metric_{$fieldName}");
                }
            }
        }
        
        $validated['metrics_data'] = !empty($metricsData) ? $metricsData : null;

        UniversityRanking::create($validated);

        $message = $isPlaceholder 
            ? 'University marked as ranked. You can add details later.' 
            : 'Ranking added successfully.';

        return redirect()->route('universities.edit.rankings', $university)
            ->with('success', $message);
    }

    /**
     * Show the form for editing a ranking.
     */
    public function edit(University $university, UniversityRanking $ranking)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.edit.rankings', $university)
                ->with('error', 'You do not have permission to edit rankings. View-only access.');
        }

        // Ensure the ranking belongs to this university
        if ($ranking->university_id !== $university->id) {
            abort(404);
        }

        $ranking->load('provider');
        $providers = RankingProvider::active()->ordered()->get();
        
        return view('universities.rankings.edit', compact('university', 'ranking', 'providers'));
    }

    /**
     * Update the specified ranking.
     */
    public function update(Request $request, University $university, UniversityRanking $ranking)
    {
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.edit.rankings', $university)
                ->with('error', 'You do not have permission to edit rankings. View-only access.');
        }

        // Ensure the ranking belongs to this university
        if ($ranking->university_id !== $university->id) {
            abort(404);
        }

        // Check if this is placeholder mode
        $isPlaceholder = $request->boolean('is_placeholder');

        $validated = $request->validate(
            UniversityRanking::validationRules($university->id, $request->ranking_provider_id, $ranking->id, $isPlaceholder)
        );

        // Process metrics data from individual form fields
        $provider = RankingProvider::findOrFail($request->ranking_provider_id);
        $metricsData = [];
        
        if ($provider->metrics_config && !$isPlaceholder) {
            foreach ($provider->metrics_config as $metric) {
                $fieldName = $metric['field_name'];
                if ($request->has("metric_{$fieldName}") && $request->input("metric_{$fieldName}") !== null) {
                    $metricsData[$fieldName] = $request->input("metric_{$fieldName}");
                }
            }
        }
        
        $validated['metrics_data'] = !empty($metricsData) ? $metricsData : null;

        $ranking->update($validated);

        return redirect()->route('universities.edit.rankings', $university)
            ->with('success', 'Ranking updated successfully.');
    }

    /**
     * Remove the specified ranking.
     */
    public function destroy(University $university, UniversityRanking $ranking)
    {
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.edit.rankings', $university)
                ->with('error', 'You do not have permission to delete rankings. View-only access.');
        }

        // Ensure the ranking belongs to this university
        if ($ranking->university_id !== $university->id) {
            abort(404);
        }

        $ranking->delete();

        return redirect()->route('universities.edit.rankings', $university)
            ->with('success', 'Ranking deleted successfully.');
    }
}

