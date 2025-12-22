<?php

namespace App\Http\Controllers;

use App\Models\LegacySurveyData;
use App\Models\Academic;
use App\Models\AcademicEmail;
use App\Models\University;
use App\Models\QsSurvey;
use App\Models\QsSurveyParticipation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LegacyDataController extends Controller
{
    /**
     * Display a listing of legacy records.
     */
    public function index(Request $request)
    {
        $query = LegacySurveyData::query();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('import_status', $request->status);
        }

        if ($request->filled('university')) {
            $query->byUniversity($request->university);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Get paginated results
        $records = $query->orderBy('created_at', 'desc')->paginate(50);

        // Calculate statistics
        $stats = [
            'total' => LegacySurveyData::count(),
            'pending' => LegacySurveyData::where('import_status', 'pending')->count(),
            'imported' => LegacySurveyData::where('import_status', 'imported')->count(),
            'errors' => LegacySurveyData::where('import_status', 'error')->count(),
            'skipped' => LegacySurveyData::where('import_status', 'skipped')->count(),
        ];

        return view('settings.legacy-data.index', compact('records', 'stats'));
    }

    /**
     * Show the CSV upload form.
     */
    public function upload()
    {
        return view('settings.legacy-data.upload');
    }

    /**
     * Process the CSV upload.
     */
    public function processUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        try {
            $file = $request->file('csv_file');
            $path = $file->getRealPath();
            $data = array_map('str_getcsv', file($path));
            
            // Get header row
            $header = array_shift($data);
            
            // Expected headers
            $expectedHeaders = [
                'Email', 'Given Name', 'Family Name', 'Gender', 'Title', 'Job Title',
                'Job Classification', 'Department', 'University - Institution', 'Country',
                'Number of years in academia', 'Broad Subject Categories', 'Specific Subjects 1',
                'Specific Subjects 2', 'Specialized In', 'Regional Knowledge', 'Research',
                'Teaching', 'Administration', 'Other', 'Social Engagement',
                'influenced your decision', 'Where did you hear about the Signup facility - OTHER', 'URL'
            ];

            // Normalize headers (remove extra spaces, handle case variations)
            $header = array_map('trim', $header);

            $importedCount = 0;
            $errorCount = 0;
            $skippedCount = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($data as $index => $row) {
                try {
                    // Skip empty rows
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    // Map CSV columns to database fields
                    $recordData = [
                        'email' => $row[0] ?? null,
                        'given_name' => $row[1] ?? null,
                        'family_name' => $row[2] ?? null,
                        'gender' => $row[3] ?? null,
                        'title' => $row[4] ?? null,
                        'job_title' => $row[5] ?? null,
                        'job_classification' => $row[6] ?? null,
                        'department' => $row[7] ?? null,
                        'university_name' => $row[8] ?? null,
                        'country' => $row[9] ?? null,
                        'years_in_academia' => is_numeric($row[10] ?? null) ? (int)$row[10] : null,
                        'broad_subject_categories' => $row[11] ?? null,
                        'specific_subject_1' => $row[12] ?? null,
                        'specific_subject_2' => $row[13] ?? null,
                        'specialized_in' => $row[14] ?? null,
                        'regional_knowledge' => $row[15] ?? null,
                        'research' => $this->parseBooleanValue($row[16] ?? null),
                        'teaching' => $this->parseBooleanValue($row[17] ?? null),
                        'administration' => $this->parseBooleanValue($row[18] ?? null),
                        'other' => $this->parseBooleanValue($row[19] ?? null),
                        'social_engagement' => $row[20] ?? null,
                        'influenced_decision' => $row[21] ?? null,
                        'signup_facility_other' => $row[22] ?? null,
                        'url' => $row[23] ?? null,
                        'import_status' => 'pending',
                    ];

                    // Check for duplicate based on email
                    if (!empty($recordData['email'])) {
                        $existingRecord = LegacySurveyData::where('email', $recordData['email'])->first();
                        if ($existingRecord) {
                            $skippedCount++;
                            continue; // Skip duplicate
                        }
                    }

                    LegacySurveyData::create($recordData);
                    $importedCount++;

                } catch (\Exception $e) {
                    $errorCount++;
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                    Log::error("Error importing legacy data row", [
                        'row' => $index + 2,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            DB::commit();

            $message = "Successfully uploaded {$importedCount} records.";
            if ($skippedCount > 0) {
                $message .= " {$skippedCount} duplicate records skipped.";
            }
            if ($errorCount > 0) {
                $message .= " {$errorCount} records failed to import.";
            }

            return redirect()->route('settings.legacy-data.index')
                ->with('success', $message)
                ->with('errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error processing CSV upload", ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error processing CSV file: ' . $e->getMessage());
        }
    }

    /**
     * Show import preview for selected records.
     */
    public function preview(Request $request)
    {
        $request->validate([
            'record_ids' => 'required|array',
            'record_ids.*' => 'exists:legacy_survey_data,id',
        ]);

        $records = LegacySurveyData::whereIn('id', $request->record_ids)
            ->where('import_status', 'pending')
            ->get();

        // For each record, find similar universities and check for duplicates
        $recordsWithMatches = $records->map(function ($record) {
            return [
                'record' => $record,
                'similar_universities' => $record->findSimilarUniversities(),
                'duplicate_academic' => $record->findDuplicateAcademic(),
            ];
        });

        return view('settings.legacy-data.preview', compact('recordsWithMatches'));
    }

    /**
     * Process the import of selected records.
     */
    public function import(Request $request)
    {
        $request->validate([
            'imports' => 'required|array',
            'imports.*.record_id' => 'required|exists:legacy_survey_data,id',
            'imports.*.action' => 'required|in:import,skip',
            'imports.*.university_id' => 'nullable|exists:universities,id',
            'imports.*.university_name' => 'nullable|string',
        ]);

        $successCount = 0;
        $skipCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            // Get or create QS Academic Survey for 2026 (last year)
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

            foreach ($request->imports as $importData) {
                $record = LegacySurveyData::find($importData['record_id']);

                if (!$record || $record->import_status !== 'pending') {
                    continue;
                }

                if ($importData['action'] === 'skip') {
                    $record->update([
                        'import_status' => 'skipped',
                        'import_notes' => 'Manually skipped during import',
                    ]);
                    $skipCount++;
                    continue;
                }

                try {
                    // Handle university
                    $university = null;
                    if (!empty($importData['university_id'])) {
                        $university = University::find($importData['university_id']);
                    } elseif (!empty($importData['university_name']) || $record->university_name) {
                        // Create new university
                        $universityData = $record->mapToUniversityData();
                        if (!empty($importData['university_name'])) {
                            $universityData['name'] = $importData['university_name'];
                        }
                        $university = University::create($universityData);
                    }

                    // Check for duplicate academic
                    $existingAcademic = $record->findDuplicateAcademic();
                    
                    if ($existingAcademic) {
                        $record->update([
                            'import_status' => 'error',
                            'import_notes' => "Duplicate email found: Academic ID {$existingAcademic->id}",
                        ]);
                        $errorCount++;
                        continue;
                    }

                    // Create academic
                    $academicData = $record->mapToAcademicData();
                    if ($university) {
                        $academicData['university_id'] = $university->id;
                    }

                    $academic = Academic::create($academicData);

                    // Create email record if email exists
                    $academicEmail = null;
                    if ($record->email) {
                        $academicEmail = AcademicEmail::create([
                            'academic_id' => $academic->id,
                            'email' => $record->email,
                            'status' => 'active',
                        ]);
                    }

                    // Create QS Survey Participation record (showing they participated in 2026 survey)
                    QsSurveyParticipation::firstOrCreate(
                        [
                            'qs_survey_id' => $lastYearSurvey->id,
                            'participant_type' => Academic::class,
                            'participant_id' => $academic->id,
                        ],
                        [
                            'academic_email_id' => $academicEmail?->id,
                            'status' => 'completed',
                            'current_page' => QsSurveyParticipation::ACADEMIC_TOTAL_PAGES,
                            'notes' => 'Legacy data imported from 2026 survey',
                            'started_at' => now()->subYear(),
                            'completed_at' => now()->subYear(),
                        ]
                    );

                    // Update legacy record
                    $record->update([
                        'import_status' => 'imported',
                        'imported_to_academic_id' => $academic->id,
                        'imported_at' => now(),
                        'import_notes' => 'Successfully imported with 2026 survey participation',
                    ]);

                    $successCount++;

                } catch (\Exception $e) {
                    $record->update([
                        'import_status' => 'error',
                        'import_notes' => 'Error: ' . $e->getMessage(),
                    ]);
                    $errorCount++;
                    $errors[] = "Record ID {$record->id}: " . $e->getMessage();
                    Log::error("Error importing legacy record", [
                        'record_id' => $record->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            DB::commit();

            $message = "Import completed: {$successCount} successful, {$skipCount} skipped, {$errorCount} errors.";

            return redirect()->route('settings.legacy-data.index')
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error during import process", ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a legacy record.
     */
    public function edit($id)
    {
        try {
            $record = LegacySurveyData::findOrFail($id);
            return response()->json($record);
        } catch (\Exception $e) {
            Log::error("Error fetching legacy record for edit", ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Record not found'], 404);
        }
    }

    /**
     * Update a legacy record.
     */
    public function update(Request $request, $id)
    {
        try {
            $record = LegacySurveyData::findOrFail($id);

            $validated = $request->validate([
                'email' => 'nullable|email',
                'given_name' => 'nullable|string|max:255',
                'family_name' => 'nullable|string|max:255',
                'gender' => 'nullable|string|max:255',
                'title' => 'nullable|string|max:255',
                'job_title' => 'nullable|string|max:255',
                'job_classification' => 'nullable|string|max:255',
                'department' => 'nullable|string|max:255',
                'university_name' => 'nullable|string|max:255',
                'country' => 'nullable|string|max:255',
                'years_in_academia' => 'nullable|integer|min:0',
                'broad_subject_categories' => 'nullable|string',
                'specific_subject_1' => 'nullable|string|max:255',
                'specific_subject_2' => 'nullable|string|max:255',
                'specialized_in' => 'nullable|string',
                'regional_knowledge' => 'nullable|string|max:255',
                'research' => 'nullable',
                'teaching' => 'nullable',
                'administration' => 'nullable',
                'other' => 'nullable',
                'social_engagement' => 'nullable|string|max:255',
                'influenced_decision' => 'nullable|string',
                'signup_facility_other' => 'nullable|string|max:255',
                'url' => 'nullable|string|max:255',
            ]);

            // Convert boolean fields
            $validated['research'] = $request->input('research') === '' ? null : ($request->input('research') === '1');
            $validated['teaching'] = $request->input('teaching') === '' ? null : ($request->input('teaching') === '1');
            $validated['administration'] = $request->input('administration') === '' ? null : ($request->input('administration') === '1');
            $validated['other'] = $request->input('other') === '' ? null : ($request->input('other') === '1');

            $record->update($validated);

            return redirect()->route('settings.legacy-data.index')
                ->with('success', 'Legacy record updated successfully.');

        } catch (\Exception $e) {
            Log::error("Error updating legacy record", ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error updating record: ' . $e->getMessage());
        }
    }

    /**
     * Delete a legacy record.
     */
    public function destroy($id)
    {
        try {
            $record = LegacySurveyData::findOrFail($id);
            $record->delete();

            return redirect()->route('settings.legacy-data.index')
                ->with('success', 'Legacy record deleted successfully.');

        } catch (\Exception $e) {
            Log::error("Error deleting legacy record", ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error deleting record: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete selected records.
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'record_ids' => 'required|array',
            'record_ids.*' => 'exists:legacy_survey_data,id',
        ]);

        try {
            $count = LegacySurveyData::whereIn('id', $request->record_ids)->delete();

            return redirect()->route('settings.legacy-data.index')
                ->with('success', "{$count} records deleted successfully.");

        } catch (\Exception $e) {
            Log::error("Error bulk deleting legacy records", ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error deleting records: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV template.
     */
    public function downloadTemplate()
    {
        $headers = [
            'Email', 'Given Name', 'Family Name', 'Gender', 'Title', 'Job Title',
            'Job Classification', 'Department', 'University - Institution', 'Country',
            'Number of years in academia', 'Broad Subject Categories', 'Specific Subjects 1',
            'Specific Subjects 2', 'Specialized In', 'Regional Knowledge', 'Research',
            'Teaching', 'Administration', 'Other', 'Social Engagement',
            'influenced your decision', 'Where did you hear about the Signup facility - OTHER', 'URL'
        ];

        $filename = 'legacy_data_template.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        fputcsv($handle, $headers);
        fclose($handle);
        exit;
    }

    /**
     * Parse boolean value from various string formats.
     */
    private function parseBooleanValue($value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = strtolower(trim($value));

        if (in_array($value, ['1', 'yes', 'true', 'y', 't'])) {
            return true;
        }

        if (in_array($value, ['0', 'no', 'false', 'n', 'f'])) {
            return false;
        }

        return null;
    }
}

