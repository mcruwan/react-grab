<?php

namespace App\Http\Controllers;

use App\Models\RankingProvider;
use Illuminate\Http\Request;

class RankingProviderController extends Controller
{
    /**
     * Display a listing of ranking providers.
     */
    public function index()
    {
        $providers = RankingProvider::withTrashed()
            ->withCount('rankings')
            ->ordered()
            ->paginate(20);

        return view('settings.ranking-providers.index', compact('providers'));
    }

    /**
     * Show the form for creating a new provider.
     */
    public function create()
    {
        return view('settings.ranking-providers.create');
    }

    /**
     * Store a newly created provider.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ranking_providers,name',
            'code' => 'required|string|max:50|unique:ranking_providers,code|alpha_dash',
            'description' => 'nullable|string|max:1000',
            'logo_url' => 'nullable|url|max:500',
            'website_url' => 'nullable|url|max:500',
            'is_active' => 'boolean',
            'display_order' => 'required|integer|min:0',
        ]);

        // Process metrics configuration
        $metricsConfig = $this->processMetricsConfig($request);
        $validated['metrics_config'] = !empty($metricsConfig) ? $metricsConfig : null;
        $validated['is_active'] = $request->has('is_active');

        RankingProvider::create($validated);

        return redirect()->route('settings.ranking-providers.index')
            ->with('success', 'Ranking provider created successfully.');
    }

    /**
     * Show the form for editing a provider.
     */
    public function edit(RankingProvider $provider)
    {
        return view('settings.ranking-providers.edit', compact('provider'));
    }

    /**
     * Update the specified provider.
     */
    public function update(Request $request, RankingProvider $provider)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ranking_providers,name,' . $provider->id,
            'code' => 'required|string|max:50|unique:ranking_providers,code,' . $provider->id . '|alpha_dash',
            'description' => 'nullable|string|max:1000',
            'logo_url' => 'nullable|url|max:500',
            'website_url' => 'nullable|url|max:500',
            'is_active' => 'boolean',
            'display_order' => 'required|integer|min:0',
        ]);

        // Process metrics configuration
        $metricsConfig = $this->processMetricsConfig($request);
        $validated['metrics_config'] = !empty($metricsConfig) ? $metricsConfig : null;
        $validated['is_active'] = $request->has('is_active');

        $provider->update($validated);

        return redirect()->route('settings.ranking-providers.index')
            ->with('success', 'Ranking provider updated successfully.');
    }

    /**
     * Remove the specified provider.
     */
    public function destroy(RankingProvider $provider)
    {
        // Check if provider has rankings
        if ($provider->rankings()->count() > 0) {
            return back()->with('error', 'Cannot delete provider with existing rankings. Please delete all rankings first.');
        }

        $provider->delete();

        return redirect()->route('settings.ranking-providers.index')
            ->with('success', 'Ranking provider deleted successfully.');
    }

    /**
     * Process metrics configuration from request.
     */
    private function processMetricsConfig(Request $request)
    {
        $metricsConfig = [];
        
        if ($request->has('metrics')) {
            foreach ($request->metrics as $metric) {
                if (!empty($metric['field_name']) && !empty($metric['label'])) {
                    $metricsConfig[] = [
                        'field_name' => $metric['field_name'],
                        'label' => $metric['label'],
                        'type' => $metric['type'] ?? 'number',
                        'min' => isset($metric['min']) ? (float) $metric['min'] : 0,
                        'max' => isset($metric['max']) ? (float) $metric['max'] : 100,
                    ];
                }
            }
        }
        
        return $metricsConfig;
    }
}

