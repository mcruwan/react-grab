<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\RankingProvider;
use App\Models\UniversityRanking;
use App\Models\Country;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class UniversityImportController extends Controller
{
    /**
     * Show the import page (redirects to CSV import).
     */
    public function showImport()
    {
        return redirect()->route('universities.import.csv');
    }

    /**
     * Show CSV import page.
     */
    public function showCsvImport()
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        return view('universities.imports.csv');
    }

    /**
     * Show text import page.
     */
    public function showTextImport()
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        return view('universities.imports.text');
    }

    /**
     * Show AI search import page.
     */
    public function showAiImport()
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        return view('universities.imports.ai');
    }

    /**
     * Download CSV template.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="universities_import_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            
            // Build header row
            $headers = [
                // Basic Info
                'name', 'country', 'city', 'established_year', 'website_url', 'type', 'status',
                // Statistics
                'total_students', 'total_faculty', 'international_students_count', 'international_faculty_count',
                // Additional
                'research_output', 'subject_strengths', 'affiliations', 'accreditations', 'description', 'notes',
                // Metadata
                'data_source', 'logo_url',
                // QS Rankings - Basic
                'qs_year', 'qs_world_ranking', 'qs_regional_ranking', 'qs_previous_rank', 'qs_overall_score',
                // QS Rankings - Metadata
                'qs_region', 'qs_size', 'qs_focus',
                // QS Rankings - Scores
                'qs_academic_reputation', 'qs_employer_reputation', 'qs_faculty_student_ratio',
                'qs_citations_per_faculty', 'qs_international_faculty_ratio', 'qs_international_student_ratio',
                'qs_international_research_network', 'qs_employment_outcomes', 'qs_sustainability',
                'qs_isd_score',
                // QS Rankings - Individual Metric Ranks
                'qs_academic_reputation_rank', 'qs_employer_reputation_rank', 'qs_faculty_student_ratio_rank',
                'qs_citations_per_faculty_rank', 'qs_international_faculty_ratio_rank', 'qs_international_student_ratio_rank',
                'qs_international_research_network_rank', 'qs_employment_outcomes_rank', 'qs_sustainability_rank',
                'qs_isd_rank',
                // THE Rankings
                'the_year', 'the_world_ranking', 'the_regional_ranking', 'the_overall_score',
                'the_teaching', 'the_research', 'the_citations', 'the_industry_income', 'the_international_outlook',
                // ARWU Rankings
                'arwu_year', 'arwu_world_ranking', 'arwu_regional_ranking', 'arwu_overall_score',
                'arwu_alumni', 'arwu_award', 'arwu_hici', 'arwu_ns', 'arwu_pub', 'arwu_pcp',
            ];
            
            fputcsv($file, $headers);
            
            // Example row 1: MIT with QS rankings
            fputcsv($file, [
                'Massachusetts Institute of Technology', 'US', 'Cambridge', '1861', 'https://www.mit.edu', 
                'private', 'active',
                11934, 1074, 3730, 456,
                'very_high', 'Engineering, Computer Science, Physics, Mathematics', 
                'AAU, APLU', 'NEASC', 'A world-renowned research university focusing on science and technology.',
                'Example university',
                'csv-import', '',
                // QS basic
                '2024', '1', '', '1', '100',
                // QS metadata
                'Americas', 'L', 'FC',
                // QS scores
                '100', '100', '100', '100', '100', '100', '100', '100', '99.8', '98.5',
                // QS ranks
                '1', '1', '1', '1', '1', '1', '1', '1', '1', '1',
                // THE
                '', '', '', '', '', '', '', '', '',
                // ARWU
                '', '', '', '', '', '', '', '', '', '',
            ]);
            
            // Example row 2: Stanford with THE rankings
            fputcsv($file, [
                'Stanford University', 'US', 'Stanford', '1885', 'https://www.stanford.edu',
                'private', 'active',
                17381, 2279, 3879, 728,
                'very_high', 'Computer Science, Business, Engineering', 
                'AAU, APLU', 'WASC', 'A leading research university known for entrepreneurship and innovation.',
                '',
                'csv-import', '',
                // QS - empty
                '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
                // THE
                '2024', '2', '', '99.5',
                '99.2', '99.8', '99.9', '100', '97.5',
                // ARWU
                '', '', '', '', '', '', '', '', '', '',
            ]);
            
            // Example row 3: Cambridge with ARWU rankings
            fputcsv($file, [
                'University of Cambridge', 'GB', 'Cambridge', '1209', 'https://www.cam.ac.uk',
                'public', 'active',
                24450, 12850, 9325, 3200,
                'very_high', 'Natural Sciences, Mathematics, Engineering, Medicine',
                'Russell Group, LERU', 'Royal Charter', 'One of the world\'s oldest and most prestigious universities.',
                '',
                'csv-import', '',
                // QS - empty
                '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
                // THE - empty
                '', '', '', '', '', '', '', '', '',
                // ARWU
                '2024', '4', '', '86.3',
                '78.5', '100', '88.2', '92.1', '78.9', '76.8',
            ]);
            
            // Example row 4: University with minimal data
            fputcsv($file, [
                'Example University', 'CA', 'Toronto', '1950', 'https://www.example.ca',
                'public', 'active',
                '', '', '', '',
                '', '', '', '', '', '',
                'manual-entry', '',
                // QS - empty
                '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '',
                // THE - empty
                '', '', '', '', '', '', '', '', '',
                // ARWU - empty
                '', '', '', '', '', '', '', '', '', '',
            ]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Preview the CSV import (validation and data display).
     */
    public function preview(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        // Check if this is pagination request (temp file already exists)
        $tempFileName = $request->input('temp_file');
        $importMode = $request->input('import_mode', 'skip');
        
        if ($tempFileName) {
            // Pagination request - load from temp file
            $path = storage_path('app/temp/' . $tempFileName);
            
            if (!file_exists($path) || !str_contains($tempFileName, 'import_' . auth()->id())) {
            return redirect()->route('universities.import.csv')
                ->with('error', 'Preview session expired. Please upload the file again.');
            }
        } else {
            // Initial upload
            $request->validate([
                'csv_file' => 'required|file|mimes:csv,txt|max:10240',
                'import_mode' => 'required|in:skip,update',
            ]);

            $file = $request->file('csv_file');
            $path = $file->getRealPath();
            
            // Store the file temporarily
            $tempFileName = 'import_' . auth()->id() . '_' . time() . '.csv';
            $file->move(storage_path('app/temp'), $tempFileName);
            $path = storage_path('app/temp/' . $tempFileName);
        }

        $previewData = [];
        $validRows = 0;
        $invalidRows = 0;
        $duplicates = 0;
        $lineNumber = 0;
        $errors = [];

        if (($handle = fopen($path, 'r')) !== false) {
            // Read and validate header row
            $header = fgetcsv($handle);
            $lineNumber++;
            
            if (!$header || count($header) < 3) {
                return back()->with('error', 'Invalid CSV format. File must contain at least name, country, and city columns.');
            }

            // Create header map
            $headerMap = array_flip(array_map('trim', array_map('strtolower', $header)));

            while (($row = fgetcsv($handle)) !== false) { // Process all rows for pagination
                $lineNumber++;
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    $data = $this->parseRow($row, $headerMap);
                    
                    // Validate required fields
                    $rowErrors = [];
                    $name = $data['university']['name'] ?? '';
                    $country = $data['university']['country'] ?? '';
                    $city = $data['university']['city'] ?? '';
                    
                    if (empty($name)) {
                        $rowErrors[] = 'Missing name';
                    }
                    if (empty($country)) {
                        $rowErrors[] = 'Missing country';
                    }

                    // Validate country code
                    if (!empty($country)) {
                        $countryExists = Country::where('code', $country)->exists();
                        if (!$countryExists) {
                            $rowErrors[] = "Invalid country code '{$country}'";
                        }
                    }

                    // Check for duplicate
                    $isDuplicate = false;
                    if (!empty($name) && !empty($country)) {
                        $existing = University::where('name', $name)
                            ->where('country', $country)
                            ->first();
                        if ($existing) {
                            $isDuplicate = true;
                            $duplicates++;
                        }
                    }

                    $status = 'valid';
                    if (!empty($rowErrors)) {
                        $status = 'error';
                        $invalidRows++;
                        $errors[] = "Line {$lineNumber}: " . implode(', ', $rowErrors);
                    } elseif ($isDuplicate && $importMode === 'skip') {
                        $status = 'skip';
                    } elseif ($isDuplicate && $importMode === 'update') {
                        $status = 'update';
                        $validRows++;
                    } else {
                        $validRows++;
                    }

                    // Extract QS metrics from nested array
                    $qsMetrics = $data['qs']['metrics_data'] ?? [];
                    
                    $previewData[] = [
                        'line' => $lineNumber,
                        'status' => $status,
                        'name' => $name,
                        'country' => $country,
                        'city' => $city,
                        'established_year' => $data['university']['established_year'] ?? '',
                        'type' => $data['university']['type'] ?? '',
                        'university_status' => $data['university']['status'] ?? '',
                        'website_url' => $data['university']['website_url'] ?? '',
                        'total_students' => $data['university']['total_students'] ?? '',
                        'total_faculty' => $data['university']['total_faculty'] ?? '',
                        'research_output' => $data['university']['research_output'] ?? '',
                        'has_qs' => !empty($data['qs']['year']) || !empty($data['qs']['world_ranking']),
                        'has_the' => !empty($data['the']['year']) || !empty($data['the']['world_ranking']),
                        'has_arwu' => !empty($data['arwu']['year']) || !empty($data['arwu']['world_ranking']),
                        // QS basic fields
                        'qs_year' => $data['qs']['year'] ?? '',
                        'qs_world_ranking' => $data['qs']['world_ranking'] ?? '',
                        'qs_regional_ranking' => $data['qs']['regional_ranking'] ?? '',
                        'qs_overall_score' => $data['qs']['overall_score'] ?? '',
                        // QS metadata (NEW)
                        'qs_previous_rank' => $qsMetrics['previous_rank'] ?? '',
                        'qs_region' => $qsMetrics['region'] ?? '',
                        'qs_size' => $qsMetrics['size'] ?? '',
                        'qs_focus' => $qsMetrics['focus'] ?? '',
                        // QS metric scores
                        'qs_academic_reputation' => $qsMetrics['academic_reputation'] ?? '',
                        'qs_employer_reputation' => $qsMetrics['employer_reputation'] ?? '',
                        'qs_faculty_student_ratio' => $qsMetrics['faculty_student_ratio'] ?? '',
                        'qs_citations_per_faculty' => $qsMetrics['citations_per_faculty'] ?? '',
                        'qs_international_faculty_ratio' => $qsMetrics['international_faculty_ratio'] ?? '',
                        'qs_international_student_ratio' => $qsMetrics['international_student_ratio'] ?? '',
                        'qs_international_research_network' => $qsMetrics['international_research_network'] ?? '',
                        'qs_employment_outcomes' => $qsMetrics['employment_outcomes'] ?? '',
                        'qs_sustainability' => $qsMetrics['sustainability'] ?? '',
                        'qs_isd_score' => $qsMetrics['isd_score'] ?? '',
                        // QS metric ranks (NEW)
                        'qs_academic_reputation_rank' => $qsMetrics['academic_reputation_rank'] ?? '',
                        'qs_employer_reputation_rank' => $qsMetrics['employer_reputation_rank'] ?? '',
                        'qs_faculty_student_ratio_rank' => $qsMetrics['faculty_student_ratio_rank'] ?? '',
                        'qs_citations_per_faculty_rank' => $qsMetrics['citations_per_faculty_rank'] ?? '',
                        'qs_international_faculty_ratio_rank' => $qsMetrics['international_faculty_ratio_rank'] ?? '',
                        'qs_international_student_ratio_rank' => $qsMetrics['international_student_ratio_rank'] ?? '',
                        'qs_international_research_network_rank' => $qsMetrics['international_research_network_rank'] ?? '',
                        'qs_employment_outcomes_rank' => $qsMetrics['employment_outcomes_rank'] ?? '',
                        'qs_sustainability_rank' => $qsMetrics['sustainability_rank'] ?? '',
                        'qs_isd_rank' => $qsMetrics['isd_rank'] ?? '',
                        // THE rankings
                        'the_year' => $data['the']['year'] ?? '',
                        'the_world_ranking' => $data['the']['world_ranking'] ?? '',
                        // ARWU rankings
                        'arwu_year' => $data['arwu']['year'] ?? '',
                        'arwu_world_ranking' => $data['arwu']['world_ranking'] ?? '',
                        'errors' => $rowErrors,
                    ];

                } catch (\Exception $e) {
                    $invalidRows++;
                    $errors[] = "Line {$lineNumber}: " . $e->getMessage();
                    $previewData[] = [
                        'line' => $lineNumber,
                        'status' => 'error',
                        'name' => '',
                        'country' => '',
                        'city' => '',
                        'type' => '',
                        'has_qs' => false,
                        'has_the' => false,
                        'has_arwu' => false,
                        'errors' => [$e->getMessage()],
                    ];
                }
            }

            fclose($handle);
        }

        // Paginate the preview data
        $perPage = 50; // Show 50 rows per page
        $currentPage = $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        
        $paginatedData = new LengthAwarePaginator(
            array_slice($previewData, $offset, $perPage),
            count($previewData),
            $perPage,
            $currentPage,
            [
                'path' => route('universities.import.csv.preview'),
                'query' => [
                    'temp_file' => $tempFileName,
                    'import_mode' => $importMode
                ]
            ]
        );

        return view('universities.import-preview', [
            'previewData' => $paginatedData,
            'totalRows' => count($previewData),
            'validRows' => $validRows,
            'invalidRows' => $invalidRows,
            'duplicates' => $duplicates,
            'importMode' => $importMode,
            'tempFileName' => $tempFileName,
            'errors' => $errors,
        ]);
    }

    /**
     * Process the CSV import after preview confirmation.
     */
    public function import(Request $request)
    {
        set_time_limit(600); // 10 minutes
        ini_set('memory_limit', '512M');

        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        $request->validate([
            'temp_file' => 'required|string',
            'import_mode' => 'required|in:skip,update',
        ]);

        $tempFile = $request->input('temp_file');
        $importMode = $request->input('import_mode', 'skip');
        $path = storage_path('app/temp/' . $tempFile);

        // Check if temp file exists and belongs to current user
        if (!file_exists($path) || !str_contains($tempFile, 'import_' . auth()->id())) {
            return redirect()->route('universities.import.csv')
                ->with('error', 'Temporary file not found or session expired. Please upload the file again.');
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = 0;
        $lineNumber = 0;
        $errorMessages = [];

        // Get ranking providers
        $qsProvider = RankingProvider::where('code', 'qs')->first();
        $theProvider = RankingProvider::where('code', 'the')->first();
        $arwuProvider = RankingProvider::where('code', 'arwu')->first();

        if (($handle = fopen($path, 'r')) !== false) {
            // Read header row
            $header = fgetcsv($handle);
            $lineNumber++;
            
            if (!$header || count($header) < 2) {
                fclose($handle);
                return back()->with('error', 'Invalid CSV format.');
            }

            // Create header map
            $headerMap = [];
            foreach ($header as $index => $headerValue) {
                $headerMap[strtolower(trim($headerValue))] = $index;
            }

            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                try {
                    $data = $this->parseRow($row, $headerMap);
                    
                    // Validate required fields
                    if (empty($data['university']['name']) || empty($data['university']['country'])) {
                        $errors++;
                        if (count($errorMessages) < 50) {
                            $errorMessages[] = "Line {$lineNumber}: Missing name or country";
                        }
                        continue;
                    }

                    DB::transaction(function () use ($data, $importMode, $qsProvider, $theProvider, $arwuProvider, &$created, &$updated, &$skipped) {
                        // Check if university exists
                        $university = University::where('name', $data['university']['name'])
                            ->where('country', $data['university']['country'])
                            ->first();

                        $isNew = false;

                        if ($university && $importMode === 'skip') {
                            $skipped++;
                            return;
                        }

                        // Set defaults
                        if (empty($data['university']['data_source'])) {
                            $data['university']['data_source'] = 'csv-import';
                        }
                        if (empty($data['university']['status'])) {
                            $data['university']['status'] = 'active';
                        }
                        // Set city to null if not provided (it's optional)
                        if (!isset($data['university']['city']) || trim($data['university']['city']) === '') {
                            $data['university']['city'] = null;
                        }

                        if ($university) {
                            $university->update($data['university']);
                        } else {
                            $university = University::create($data['university']);
                            $isNew = true;
                        }

                        // Handle rankings
                        if (!empty($data['qs']) && $qsProvider) {
                            $this->createOrUpdateRanking($university, $qsProvider, $data['qs']);
                        }

                        if (!empty($data['the']) && $theProvider) {
                            $this->createOrUpdateRanking($university, $theProvider, $data['the']);
                        }

                        if (!empty($data['arwu']) && $arwuProvider) {
                            $this->createOrUpdateRanking($university, $arwuProvider, $data['arwu']);
                        }

                        if ($isNew) {
                            $created++;
                        } else {
                            $updated++;
                        }
                    });

                } catch (\Exception $e) {
                    $errors++;
                    if (count($errorMessages) < 50) {
                        $errorMessages[] = "Line {$lineNumber}: " . $e->getMessage();
                    }
                }

                // Free memory every 100 rows
                if ($lineNumber % 100 === 0) {
                    gc_collect_cycles();
                }
            }

            fclose($handle);
        }

        // Delete the temporary file
        if (file_exists($path)) {
            unlink($path);
        }

        // Clear cache
        Cache::forget('university_countries');
        Cache::forget('universities_active_count');
        Cache::forget('universities_qs_ranked_count');

        // Build result message
        $message = "Import completed: {$created} created, {$updated} updated, {$skipped} skipped, {$errors} errors.";
        
        if (!empty($errorMessages) && count($errorMessages) <= 10) {
            $message .= '<br><strong>Errors:</strong> ' . implode('; ', $errorMessages);
        } elseif (count($errorMessages) > 10) {
            $message .= '<br><strong>First 10 errors:</strong> ' . implode('; ', array_slice($errorMessages, 0, 10));
        }

        $messageType = $errors > 0 ? 'warning' : 'success';

        return redirect()
            ->route('universities.index')
            ->with($messageType, $message);
    }

    /**
     * Parse a CSV row into structured data.
     */
    protected function parseRow(array $row, array $headerMap): array
    {
        $getValue = function ($field) use ($row, $headerMap) {
            $index = $headerMap[strtolower($field)] ?? null;
            if ($index === null) {
                return null;
            }
            $value = $row[$index] ?? '';
            return trim($value) === '' ? null : trim($value);
        };

        $data = [
            'university' => [],
            'qs' => [],
            'the' => [],
            'arwu' => [],
        ];

        // Basic university fields
        $universityFields = [
            'name', 'country', 'city', 'established_year', 'website_url', 'type', 'status',
            'total_students', 'total_faculty', 'international_students_count', 'international_faculty_count',
            'research_output', 'subject_strengths', 'affiliations', 'accreditations', 
            'description', 'notes', 'data_source', 'logo_url',
        ];

        foreach ($universityFields as $field) {
            $value = $getValue($field);
            if ($value !== null) {
                $data['university'][$field] = $value;
            }
        }

        // QS Rankings
        $qsFields = [
            'year' => 'qs_year',
            'world_ranking' => 'qs_world_ranking',
            'regional_ranking' => 'qs_regional_ranking',
            'overall_score' => 'qs_overall_score',
        ];
        $qsMetrics = [
            // Metadata
            'region' => 'qs_region',
            'size' => 'qs_size',
            'focus' => 'qs_focus',
            'previous_rank' => 'qs_previous_rank',
            // Scores
            'academic_reputation' => 'qs_academic_reputation',
            'employer_reputation' => 'qs_employer_reputation',
            'faculty_student_ratio' => 'qs_faculty_student_ratio',
            'citations_per_faculty' => 'qs_citations_per_faculty',
            'international_faculty_ratio' => 'qs_international_faculty_ratio',
            'international_student_ratio' => 'qs_international_student_ratio',
            'international_research_network' => 'qs_international_research_network',
            'employment_outcomes' => 'qs_employment_outcomes',
            'sustainability' => 'qs_sustainability',
            'isd_score' => 'qs_isd_score',
            // Ranks
            'academic_reputation_rank' => 'qs_academic_reputation_rank',
            'employer_reputation_rank' => 'qs_employer_reputation_rank',
            'faculty_student_ratio_rank' => 'qs_faculty_student_ratio_rank',
            'citations_per_faculty_rank' => 'qs_citations_per_faculty_rank',
            'international_faculty_ratio_rank' => 'qs_international_faculty_ratio_rank',
            'international_student_ratio_rank' => 'qs_international_student_ratio_rank',
            'international_research_network_rank' => 'qs_international_research_network_rank',
            'employment_outcomes_rank' => 'qs_employment_outcomes_rank',
            'sustainability_rank' => 'qs_sustainability_rank',
            'isd_rank' => 'qs_isd_rank',
        ];

        foreach ($qsFields as $key => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['qs'][$key] = $value;
            }
        }
        
        $data['qs']['metrics_data'] = [];
        foreach ($qsMetrics as $metricKey => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['qs']['metrics_data'][$metricKey] = $value;
            }
        }

        // THE Rankings
        $theFields = [
            'year' => 'the_year',
            'world_ranking' => 'the_world_ranking',
            'regional_ranking' => 'the_regional_ranking',
            'overall_score' => 'the_overall_score',
        ];
        $theMetrics = [
            'teaching' => 'the_teaching',
            'research' => 'the_research',
            'citations' => 'the_citations',
            'industry_income' => 'the_industry_income',
            'international_outlook' => 'the_international_outlook',
        ];

        foreach ($theFields as $key => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['the'][$key] = $value;
            }
        }
        
        $data['the']['metrics_data'] = [];
        foreach ($theMetrics as $metricKey => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['the']['metrics_data'][$metricKey] = $value;
            }
        }

        // ARWU Rankings
        $arwuFields = [
            'year' => 'arwu_year',
            'world_ranking' => 'arwu_world_ranking',
            'regional_ranking' => 'arwu_regional_ranking',
            'overall_score' => 'arwu_overall_score',
        ];
        $arwuMetrics = [
            'alumni' => 'arwu_alumni',
            'award' => 'arwu_award',
            'hici' => 'arwu_hici',
            'ns' => 'arwu_ns',
            'pub' => 'arwu_pub',
            'pcp' => 'arwu_pcp',
        ];

        foreach ($arwuFields as $key => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['arwu'][$key] = $value;
            }
        }
        
        $data['arwu']['metrics_data'] = [];
        foreach ($arwuMetrics as $metricKey => $csvField) {
            $value = $getValue($csvField);
            if ($value !== null) {
                $data['arwu']['metrics_data'][$metricKey] = $value;
            }
        }

        return $data;
    }

    /**
     * Preview text import - validate and show what will be imported.
     */
    public function previewText(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        $validated = $request->validate([
            'country' => 'required|string|exists:countries,code',
            'university_names' => 'required|string',
            'import_mode' => 'required|in:skip,update',
        ]);

        $country = $validated['country'];
        $importMode = $validated['import_mode'];
        $universityNamesText = $validated['university_names'];

        // Get country name
        $countryModel = Country::where('code', $country)->first();
        $countryName = $countryModel ? $countryModel->name : $country;

        // Split by new lines and clean up
        $names = array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $universityNamesText)),
            function($name) {
                return !empty($name);
            }
        );

        if (empty($names)) {
            return back()->withInput()->with('error', 'No university names provided.');
        }

        $previewData = [];
        $newCount = 0;
        $duplicateCount = 0;
        $errorCount = 0;

        foreach ($names as $name) {
            $status = 'new';
            $error = null;

            // Validate name length
            if (strlen($name) > 255) {
                $status = 'error';
                $error = 'Name too long (max 255 characters)';
                $errorCount++;
            } elseif (strlen($name) < 2) {
                $status = 'error';
                $error = 'Name too short (min 2 characters)';
                $errorCount++;
            } else {
                // Check if university exists
                $existing = University::where('name', $name)
                    ->where('country', $country)
                    ->first();

                if ($existing) {
                    $status = 'duplicate';
                    $duplicateCount++;
                } else {
                    $newCount++;
                }
            }

            $previewData[] = [
                'name' => $name,
                'status' => $status,
                'error' => $error,
            ];
        }

        return view('universities.import-text-preview', [
            'previewData' => $previewData,
            'country' => $country,
            'countryName' => $countryName,
            'importMode' => $importMode,
            'newCount' => $newCount,
            'duplicateCount' => $duplicateCount,
            'errorCount' => $errorCount,
            'universityNamesRaw' => $universityNamesText,
            'importType' => 'text',
        ]);
    }

    /**
     * Import universities from text (after preview confirmation).
     */
    public function importTextConfirm(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        $validated = $request->validate([
            'country' => 'required|string|exists:countries,code',
            'university_names' => 'required|string',
            'import_mode' => 'required|in:skip,update',
        ]);

        $country = $validated['country'];
        $importMode = $validated['import_mode'];
        $universityNamesText = $validated['university_names'];

        // Split by new lines and clean up
        $names = array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $universityNamesText)),
            function($name) {
                return !empty($name);
            }
        );

        if (empty($names)) {
            return redirect()->route('universities.import.text')->with('error', 'No university names provided.');
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = 0;
        $errorMessages = [];

        DB::beginTransaction();
        try {
            foreach ($names as $name) {
                try {
                    // Skip invalid names
                    if (strlen($name) > 255 || strlen($name) < 2) {
                        $errors++;
                        continue;
                    }

                    // Check if university exists
                    $university = University::where('name', $name)
                        ->where('country', $country)
                        ->first();

                    if ($university && $importMode === 'skip') {
                        $skipped++;
                        continue;
                    }

                    if ($university && $importMode === 'update') {
                        // University exists, update if needed
                        $university->update([
                            'country' => $country,
                            'status' => 'active',
                        ]);
                        $updated++;
                    } else {
                        // Create new university
                        University::create([
                            'name' => $name,
                            'country' => $country,
                            'status' => 'active',
                            'data_source' => 'text-import',
                        ]);
                        $created++;
                    }
                } catch (\Exception $e) {
                    $errors++;
                    if (count($errorMessages) < 10) {
                        $errorMessages[] = "'{$name}': " . $e->getMessage();
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('universities.import.text')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }

        // Clear cache
        Cache::forget('university_countries');
        Cache::forget('universities_active_count');

        // Build result message
        $message = "Import completed: {$created} created, {$updated} updated, {$skipped} skipped";
        if ($errors > 0) {
            $message .= ", {$errors} errors";
        }
        $message .= ".";
        
        if (!empty($errorMessages)) {
            $message .= '<br><strong>Errors:</strong> ' . implode('; ', $errorMessages);
        }

        $messageType = $errors > 0 ? 'warning' : 'success';

        return redirect()
            ->route('universities.index')
            ->with($messageType, $message);
    }

    /**
     * Create or update a ranking for a university.
     */
    protected function createOrUpdateRanking(University $university, RankingProvider $provider, array $rankingData): void
    {
        // Only create ranking if we have at least year or world_ranking
        if (empty($rankingData['year']) && empty($rankingData['world_ranking'])) {
            return;
        }

        $metricsData = $rankingData['metrics_data'] ?? [];
        unset($rankingData['metrics_data']);

        $rankingData['metrics_data'] = !empty($metricsData) ? $metricsData : null;
        $rankingData['ranking_provider_id'] = $provider->id;
        $rankingData['university_id'] = $university->id;

        // Try to find existing ranking
        $existingRanking = null;
        if (!empty($rankingData['year'])) {
            $existingRanking = UniversityRanking::where('university_id', $university->id)
                ->where('ranking_provider_id', $provider->id)
                ->where('year', $rankingData['year'])
                ->first();
        }

        if ($existingRanking) {
            // Update existing
            $existingRanking->update($rankingData);
        } else {
            // Create new
            UniversityRanking::create($rankingData);
        }
    }

    /**
     * AI Search Preview - Use AI to find universities in a country.
     */
    public function aiSearchPreview(Request $request)
    {
        set_time_limit(180); // 3 minutes for AI search

        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        $validated = $request->validate([
            'country' => 'required|string|exists:countries,code',
            'model_id' => 'required|string',
            'import_mode' => 'required|in:skip,update',
            'university_type' => 'nullable|string|in:all,public,private',
            'limit' => 'nullable|integer|min:10|max:200',
        ]);

        $country = $validated['country'];
        $modelId = $validated['model_id'];
        $importMode = $validated['import_mode'];
        $universityType = $validated['university_type'] ?? 'all';
        $limit = $validated['limit'] ?? 50;

        // Get country name
        $countryModel = Country::where('code', $country)->first();
        $countryName = $countryModel ? $countryModel->name : $country;

        // Get API key
        $apiKey = AppSetting::getOpenRouterApiKey();
        if (empty($apiKey)) {
            return back()->withInput()->with('error', 'OpenRouter API key is not configured. Please configure it in Settings > API Settings.');
        }

        // Build type-specific instructions
        $typeInstruction = '';
        if ($universityType === 'public') {
            $typeInstruction = "\n- Focus ONLY on PUBLIC universities (government-funded, state universities, public institutions)";
        } elseif ($universityType === 'private') {
            $typeInstruction = "\n- Focus ONLY on PRIVATE universities (privately-funded, non-government institutions)";
        } else {
            $typeInstruction = "\n- Include both public and private universities";
        }

        // Construct the prompt
        $prompt = <<<PROMPT
Search the internet for officially recognized universities in {$countryName}.{$typeInstruction}

TARGET: Find approximately {$limit} universities (you may return slightly more or fewer based on what exists)

CRITICAL REQUIREMENTS:
1. SEARCH ONLINE - You MUST use web search to find REAL universities
2. NO HALLUCINATION - Only list universities that actually exist and can be verified online
3. NO DUPLICATES - Each university should appear only ONCE in the list
4. NO VARIATIONS - Do not create multiple entries for the same university with different campuses/branches
5. VERIFIED ONLY - Only include officially recognized/accredited universities
6. MAIN INSTITUTIONS - Only list the main university name, not individual campuses or branches

QUALITY OVER QUANTITY:
- It's better to return fewer verified real universities than to hallucinate fake ones
- If you're unsure about a university's existence, DO NOT include it
- Each entry must be a distinct, real university that you can find online
- Stop when you reach approximately {$limit} universities or run out of verified results

FORMAT:
Return ONLY a JSON array of university names:
["University Name 1", "University Name 2", "University Name 3"]

Do NOT include explanatory text, just the JSON array.
PROMPT;

        try {
            // Calculate max_tokens based on requested limit
            // Roughly: 50 universities = 2000 tokens, 100 = 4000, 200 = 8000
            $maxTokens = min(8000, max(2000, $limit * 40));

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data - University AI Search',
                'Content-Type' => 'application/json',
            ])->timeout(150)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $modelId,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a research assistant with web search capabilities. Your task is to search the internet for REAL universities only. CRITICAL: You must NEVER hallucinate, make up, or invent university names. Only return universities you can actually find and verify online. If you cannot verify a university exists, do NOT include it. Quality and accuracy are more important than quantity. Return ONLY a valid JSON array of verified university names.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'max_tokens' => $maxTokens,
                'temperature' => 0.1, // Very low temperature for factual accuracy and less creativity
            ]);

            if (!$response->successful()) {
                $error = $response->json();
                return back()->withInput()->with('error', 'AI search failed: ' . ($error['error']['message'] ?? 'Unknown error'));
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';

            // Parse the JSON response
            $universities = $this->parseAiUniversityList($content);

            if (empty($universities)) {
                return back()->withInput()->with('error', 'AI did not return any universities. The response may have been in an unexpected format.');
            }

            // Remove duplicates (case-insensitive)
            $universities = array_values(array_unique(array_map('trim', $universities), SORT_STRING));
            
            // Detect if AI is hallucinating (too many similar names)
            $similarityThreshold = $this->detectHallucination($universities);
            if ($similarityThreshold > 0.5) {
                return back()->withInput()->with('error', 'AI returned suspicious results with many similar/duplicate entries. This suggests the AI may be hallucinating. Please try again with a different AI model or use the university type filter to get more focused results.');
            }

            // Check each university against database
            $previewData = [];
            $newCount = 0;
            $duplicateCount = 0;
            $errorCount = 0;

            foreach ($universities as $name) {
                $status = 'new';
                $error = null;

                // Validate name length
                if (strlen($name) > 255) {
                    $status = 'error';
                    $error = 'Name too long (max 255 characters)';
                    $errorCount++;
                } elseif (strlen($name) < 2) {
                    $status = 'error';
                    $error = 'Name too short (min 2 characters)';
                    $errorCount++;
                } else {
                    // Check if university exists
                    $existing = University::where('name', $name)
                        ->where('country', $country)
                        ->first();

                    if ($existing) {
                        $status = 'duplicate';
                        $duplicateCount++;
                    } else {
                        $newCount++;
                    }
                }

                $previewData[] = [
                    'name' => $name,
                    'status' => $status,
                    'error' => $error,
                ];
            }

            return view('universities.import-text-preview', [
                'previewData' => $previewData,
                'country' => $country,
                'countryName' => $countryName,
                'importMode' => $importMode,
                'newCount' => $newCount,
                'duplicateCount' => $duplicateCount,
                'errorCount' => $errorCount,
                'universityNamesRaw' => implode("\n", $universities),
                'importType' => 'ai',
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return back()->withInput()->with('error', 'AI search request timed out. The AI model took too long to respond. Try searching with a university type filter (public or private only) to get faster results.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'AI search failed: ' . $e->getMessage());
        }
    }

    /**
     * Detect if AI is hallucinating by checking for suspicious patterns.
     */
    protected function detectHallucination(array $universities): float
    {
        if (count($universities) < 10) {
            return 0; // Too few to detect patterns
        }

        // Check for repetitive patterns (same base name with suffixes)
        $baseNames = [];
        foreach ($universities as $name) {
            // Extract base name (first 3-5 words)
            $words = explode(' ', $name);
            $baseName = implode(' ', array_slice($words, 0, min(4, count($words))));
            
            if (!isset($baseNames[$baseName])) {
                $baseNames[$baseName] = 0;
            }
            $baseNames[$baseName]++;
        }

        // Calculate ratio of duplicated base names
        $duplicatedCount = 0;
        foreach ($baseNames as $count) {
            if ($count > 2) { // If same base appears more than twice, it's suspicious
                $duplicatedCount += $count;
            }
        }

        return $duplicatedCount / count($universities);
    }

    /**
     * Parse AI response to extract university names.
     */
    protected function parseAiUniversityList(string $content): array
    {
        // Try to extract JSON array from the response
        // Handle cases where AI might include markdown code blocks
        $content = trim($content);
        
        // Remove markdown code blocks if present
        $content = preg_replace('/```json\s*/i', '', $content);
        $content = preg_replace('/```\s*/', '', $content);
        $content = trim($content);

        // Try to find JSON array in the content
        if (preg_match('/\[.*\]/s', $content, $matches)) {
            $jsonString = $matches[0];
            try {
                $decoded = json_decode($jsonString, true);
                if (is_array($decoded)) {
                    // Filter out empty strings and ensure all are strings
                    return array_values(array_filter(array_map('trim', $decoded), function($item) {
                        return is_string($item) && !empty($item);
                    }));
                }
            } catch (\Exception $e) {
                // JSON parsing failed, continue to fallback
            }
        }

        // Fallback: try to parse as lines
        $lines = explode("\n", $content);
        $universities = [];
        foreach ($lines as $line) {
            $line = trim($line);
            // Remove common prefixes like "- ", "* ", numbers, etc.
            $line = preg_replace('/^[\-\*\d\.\)\]\s]+/', '', $line);
            $line = trim($line);
            if (!empty($line) && strlen($line) > 2) {
                $universities[] = $line;
            }
        }

        return $universities;
    }

    /**
     * Confirm and import universities from AI search.
     */
    public function aiSearchConfirm(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to import universities. View-only access.');
        }

        $validated = $request->validate([
            'country' => 'required|string|exists:countries,code',
            'university_names' => 'required|string',
            'import_mode' => 'required|in:skip,update',
        ]);

        $country = $validated['country'];
        $importMode = $validated['import_mode'];
        $universityNamesText = $validated['university_names'];

        // Split by new lines and clean up
        $names = array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $universityNamesText)),
            function($name) {
                return !empty($name);
            }
        );

        if (empty($names)) {
            return redirect()->route('universities.import.ai')->with('error', 'No university names provided.');
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = 0;
        $errorMessages = [];

        DB::beginTransaction();
        try {
            foreach ($names as $name) {
                try {
                    // Skip invalid names
                    if (strlen($name) > 255 || strlen($name) < 2) {
                        $errors++;
                        continue;
                    }

                    // Check if university exists
                    $university = University::where('name', $name)
                        ->where('country', $country)
                        ->first();

                    if ($university && $importMode === 'skip') {
                        $skipped++;
                        continue;
                    }

                    if ($university && $importMode === 'update') {
                        // University exists, update if needed
                        $university->update([
                            'country' => $country,
                            'status' => 'active',
                        ]);
                        $updated++;
                    } else {
                        // Create new university
                        University::create([
                            'name' => $name,
                            'country' => $country,
                            'status' => 'active',
                            'data_source' => 'ai-search',
                        ]);
                        $created++;
                    }
                } catch (\Exception $e) {
                    $errors++;
                    if (count($errorMessages) < 10) {
                        $errorMessages[] = "'{$name}': " . $e->getMessage();
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->route('universities.import.ai')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }

        // Clear cache
        Cache::forget('university_countries');
        Cache::forget('universities_active_count');

        // Build result message
        $message = "AI Search Import completed: {$created} created, {$updated} updated, {$skipped} skipped";
        if ($errors > 0) {
            $message .= ", {$errors} errors";
        }
        $message .= ".";
        
        if (!empty($errorMessages)) {
            $message .= '<br><strong>Errors:</strong> ' . implode('; ', $errorMessages);
        }

        $messageType = $errors > 0 ? 'warning' : 'success';

        return redirect()
            ->route('universities.index')
            ->with($messageType, $message);
    }
}

