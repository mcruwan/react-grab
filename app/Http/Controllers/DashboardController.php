<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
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
        
        // Cache dashboard data for 15 minutes (900 seconds)
        // This significantly improves performance for frequently accessed dashboard
        $cacheKey = 'dashboard_stats_' . $user->id;
        $dashboardData = Cache::remember($cacheKey, 900, function() {
            // Basic statistics (cached together for efficiency)
            $stats = [
                'total_universities' => University::count(),
                'total_academics' => Academic::count(),
                'active_universities' => University::where('status', 'active')->count(),
                'active_academics' => Academic::where('status', 'active')->count(),
            ];
            
            // Top ranked universities (QS World Ranking)
            // Using the new rankings relationship
            $topUniversities = University::with(['rankings' => function($query) {
                    $query->whereHas('provider', function($q) {
                        $q->where('code', 'qs')->where('is_active', true);
                    })
                    ->latestFirst()
                    ->take(1);
                }])
                ->where('status', 'active')
                ->whereHas('rankings', function($query) {
                    $query->whereHas('provider', function($q) {
                        $q->where('code', 'qs')->where('is_active', true);
                    })
                    ->whereNotNull('world_ranking');
                })
                ->get()
                ->map(function($university) {
                    $latestQsRanking = $university->rankings->first();
                    return (object)[
                        'name' => $university->name,
                        'country' => $university->country,
                        'qs_world_ranking' => $latestQsRanking ? $latestQsRanking->world_ranking : null,
                        'qs_overall_score' => $latestQsRanking ? $latestQsRanking->overall_score : null,
                    ];
                })
                ->filter(function($uni) {
                    return $uni->qs_world_ranking !== null;
                })
                ->sortBy('qs_world_ranking')
                ->take(5)
                ->values();
            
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
            
            // Subject categories distribution - OPTIMIZED using MySQL JSON functions
            // Instead of loading all records, use JSON extraction in SQL
            $subjectCategories = collect();
            
            if (DB::getDriverName() === 'mysql') {
                // MySQL 5.7+ optimized approach using JSON functions
                // Extract all JSON array elements and count them directly in SQL
                $categoryResults = DB::select("
                    SELECT 
                        JSON_UNQUOTE(JSON_EXTRACT(broad_subject_categories, CONCAT('$[', numbers.n, ']'))) as category,
                        COUNT(*) as total
                    FROM academics
                    CROSS JOIN (
                        SELECT 0 as n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION 
                        SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9
                    ) numbers
                    WHERE broad_subject_categories IS NOT NULL
                        AND JSON_EXTRACT(broad_subject_categories, CONCAT('$[', numbers.n, ']')) IS NOT NULL
                    GROUP BY category
                    ORDER BY total DESC
                    LIMIT 10
                ");
                
                foreach ($categoryResults as $result) {
                    $subjectCategories->push((object)[
                        'broad_subject_category' => $result->category,
                        'total' => $result->total
                    ]);
                }
            } else {
                // Fallback for non-MySQL databases (though we're using MySQL)
                // This is kept as a safety fallback
                $academics = Academic::whereNotNull('broad_subject_categories')
                    ->select('broad_subject_categories')
                    ->get();
                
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
                $subjectCategories = $subjectCategories->take(10);
            }
            
            // Research vs Teaching statistics
            $researchStats = [
                'research_focused' => Academic::where('research', true)->count(),
                'teaching_focused' => Academic::where('teaching', true)->count(),
                'administration_focused' => Academic::where('administration', true)->count(),
            ];
            
            return compact(
                'stats',
                'topUniversities',
                'universitiesByCountry',
                'academicsByCountry',
                'academicRanks',
                'subjectCategories',
                'researchStats'
            );
        });
        
        return view('dashboard', array_merge(['user' => $user], $dashboardData));
    }
}
