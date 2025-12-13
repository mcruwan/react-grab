<?php

namespace App\Http\Controllers;

use App\Models\RankingMethodology;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RankingMethodologyController extends Controller
{
    /**
     * Display the methodology index page.
     */
    public function index()
    {
        $methodologies = RankingMethodology::where('is_active', true)
            ->orderBy('provider_name')
            ->get();

        return view('settings.methodologies.index', [
            'methodologies' => $methodologies,
        ]);
    }

    /**
     * Display a specific methodology.
     */
    public function show(RankingMethodology $methodology)
    {
        return view('settings.methodologies.show', [
            'methodology' => $methodology,
        ]);
    }

    /**
     * Get methodology data as JSON (for AI agents).
     */
    public function json(RankingMethodology $methodology): JsonResponse
    {
        return response()->json([
            'provider' => [
                'code' => $methodology->provider_code,
                'name' => $methodology->provider_name,
                'version' => $methodology->version,
            ],
            'methodology' => $methodology->methodology_data,
            'meta' => $methodology->meta,
            'verified_at' => $methodology->verified_at?->toIso8601String(),
        ]);
    }

    /**
     * Get methodology as plain text (for AI agents).
     */
    public function text(RankingMethodology $methodology)
    {
        return response($methodology->toAIReadableFormat(), 200)
            ->header('Content-Type', 'text/plain');
    }

    /**
     * Get a specific section of the methodology.
     */
    public function section(RankingMethodology $methodology, string $section): JsonResponse
    {
        $data = $methodology->getSection($section);
        
        if ($data === null) {
            return response()->json(['error' => 'Section not found'], 404);
        }

        return response()->json([
            'section' => $section,
            'data' => $data,
        ]);
    }

    /**
     * Search methodology content.
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->input('q');
        $provider = $request->input('provider');

        if (!$query) {
            return response()->json(['error' => 'Query parameter required'], 400);
        }

        $methodologyQuery = RankingMethodology::where('is_active', true);
        
        if ($provider) {
            $methodologyQuery->where('provider_code', $provider);
        }

        $methodologies = $methodologyQuery->get();
        $results = [];

        foreach ($methodologies as $methodology) {
            $matches = $this->searchInData($methodology->methodology_data, $query, '');
            if (!empty($matches)) {
                $results[] = [
                    'provider' => $methodology->provider_code,
                    'version' => $methodology->version,
                    'matches' => $matches,
                ];
            }
        }

        return response()->json([
            'query' => $query,
            'results' => $results,
        ]);
    }

    /**
     * Recursively search in methodology data.
     */
    protected function searchInData(array $data, string $query, string $path): array
    {
        $matches = [];
        $query = strtolower($query);

        foreach ($data as $key => $value) {
            $currentPath = $path ? "{$path}.{$key}" : $key;

            if (is_array($value)) {
                $matches = array_merge($matches, $this->searchInData($value, $query, $currentPath));
            } else {
                if (str_contains(strtolower((string) $value), $query) || 
                    str_contains(strtolower($key), $query)) {
                    $matches[] = [
                        'path' => $currentPath,
                        'key' => $key,
                        'value' => $value,
                    ];
                }
            }
        }

        return $matches;
    }

    /**
     * Get indicators summary for quick reference.
     */
    public function indicators(RankingMethodology $methodology): JsonResponse
    {
        $indicators = $methodology->getIndicators();
        
        $summary = [];
        foreach ($indicators as $key => $indicator) {
            if ($key === '_title' || $key === '_description') continue;
            
            $summary[$key] = [
                'name' => $indicator['name'] ?? $key,
                'abbreviation' => $indicator['abbreviation'] ?? null,
                'weight' => $indicator['weight'] ?? null,
                'weight_decimal' => $indicator['weight_decimal'] ?? null,
                'lens' => $indicator['lens'] ?? null,
            ];
        }

        return response()->json([
            'provider' => $methodology->provider_code,
            'indicators' => $summary,
        ]);
    }
}

