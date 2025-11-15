<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\University;
use App\Models\Academic;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Basic statistics
        $stats = [
            'total_universities' => University::count(),
            'total_academics' => Academic::count(),
            'active_universities' => University::where('status', 'active')->count(),
            'active_academics' => Academic::where('status', 'active')->count(),
        ];
        
        // Top ranked universities (QS World Ranking)
        $topUniversities = University::whereNotNull('qs_world_ranking')
            ->where('status', 'active')
            ->orderBy('qs_world_ranking', 'asc')
            ->take(5)
            ->get(['name', 'country', 'qs_world_ranking', 'qs_overall_score']);
        
        // Universities by country (top 5)
        $universitiesByCountry = University::select('country', DB::raw('count(*) as total'))
            ->groupBy('country')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
        
        // Academics by country (top 5)
        $academicsByCountry = Academic::select('country', DB::raw('count(*) as total'))
            ->groupBy('country')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();
        
        // Academic ranks distribution
        $academicRanks = Academic::select('academic_rank', DB::raw('count(*) as total'))
            ->whereNotNull('academic_rank')
            ->groupBy('academic_rank')
            ->orderBy('total', 'desc')
            ->get();
        
        // Subject categories distribution (from JSON field)
        // Since broad_subject_categories is a JSON field, we'll get unique categories
        $subjectCategories = collect();
        $academics = Academic::whereNotNull('broad_subject_categories')->get();
        
        $categoryCounts = [];
        foreach ($academics as $academic) {
            $categories = $academic->broad_subject_categories ?? [];
            foreach ($categories as $category) {
                if (!isset($categoryCounts[$category])) {
                    $categoryCounts[$category] = 0;
                }
                $categoryCounts[$category]++;
            }
        }
        
        arsort($categoryCounts);
        foreach ($categoryCounts as $category => $count) {
            $subjectCategories->push((object)[
                'broad_subject_category' => $category,
                'total' => $count
            ]);
        }
        
        $subjectCategories = $subjectCategories->take(10); // Top 10 categories
        
        // Research vs Teaching statistics
        $researchStats = [
            'research_focused' => Academic::where('research', true)->count(),
            'teaching_focused' => Academic::where('teaching', true)->count(),
            'administration_focused' => Academic::where('administration', true)->count(),
        ];
        
        return view('dashboard', compact(
            'user',
            'stats',
            'topUniversities',
            'universitiesByCountry',
            'academicsByCountry',
            'academicRanks',
            'subjectCategories',
            'researchStats'
        ));
    }
}
