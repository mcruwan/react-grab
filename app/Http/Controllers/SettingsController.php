<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Services\OptionsService;

class SettingsController extends Controller
{
    /**
     * Model mapping for option types
     */
    private $optionModels = [
        'titles' => \App\Models\Title::class,
        'genders' => \App\Models\Gender::class,
        'academic-ranks' => \App\Models\AcademicRank::class,
        'regions' => \App\Models\Region::class,
        'countries' => \App\Models\Country::class,
        'subject-categories' => \App\Models\SubjectCategory::class,
        'subjects' => \App\Models\Subject::class,
        'job-classifications' => \App\Models\JobClassification::class,
        'social-engagement-options' => \App\Models\SocialEngagementOption::class,
        'academic-statuses' => \App\Models\AcademicStatus::class,
        'consent-statuses' => \App\Models\ConsentStatus::class,
        'university-types' => \App\Models\UniversityType::class,
        'university-statuses' => \App\Models\UniversityStatus::class,
        'research-output-levels' => \App\Models\ResearchOutputLevel::class,
        'email-statuses' => \App\Models\EmailStatus::class,
        'languages' => \App\Models\Language::class,
    ];

    /**
     * Display labels for option types
     */
    private $optionLabels = [
        'titles' => 'Titles',
        'genders' => 'Genders',
        'academic-ranks' => 'Academic Ranks',
        'regions' => 'Regions',
        'countries' => 'Countries',
        'subject-categories' => 'Subject Categories',
        'subjects' => 'Subjects',
        'job-classifications' => 'Job Classifications',
        'social-engagement-options' => 'Social Engagement Options',
        'academic-statuses' => 'Academic Statuses',
        'consent-statuses' => 'Consent Statuses',
        'university-types' => 'University Types',
        'university-statuses' => 'University Statuses',
        'research-output-levels' => 'Research Output Levels',
        'email-statuses' => 'Email Statuses',
        'languages' => 'Languages',
    ];

    /**
     * Show settings dashboard
     */
    public function index()
    {
        return view('settings.index');
    }

    /**
     * Show dropdown data management page
     */
    public function dropdownData()
    {
        return view('settings.dropdown-data');
    }

    /**
     * List all options of a specific type
     */
    public function listOptions($type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $label = $this->optionLabels[$type];
        
        $options = $modelClass::withTrashed()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(50);

        // Check if this model has parent-child relationship (for regions/subjects)
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = $modelClass::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.index', compact('options', 'type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Show form to create a new option
     */
    public function createOption($type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $label = $this->optionLabels[$type];
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.create', compact('type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Store a new option
     */
    public function storeOption(Request $request, $type)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        
        $validationRules = [
            'name' => 'required|string|max:255|unique:' . (new $modelClass)->getTable() . ',name',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];

        // Add parent_id validation for hierarchical models
        if ($type === 'regions') {
            $validationRules['parent_id'] = 'nullable|exists:regions,id';
        } elseif ($type === 'subjects') {
            $validationRules['subject_category_id'] = 'nullable|exists:subject_categories,id';
            $validationRules['display_name'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($validationRules);
        $validated['is_active'] = $request->has('is_active');

        $modelClass::create($validated);

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' created successfully');
    }

    /**
     * Show form to edit an option
     */
    public function editOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        $label = $this->optionLabels[$type];
        $hasParent = $type === 'regions' || $type === 'subjects';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        }

        return view('settings.options.edit', compact('option', 'type', 'label', 'hasParent', 'parentOptions'));
    }

    /**
     * Update an option
     */
    public function updateOption(Request $request, $type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        
        $validationRules = [
            'name' => 'required|string|max:255|unique:' . $option->getTable() . ',name,' . $id,
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ];

        // Add parent_id validation for hierarchical models
        if ($type === 'regions') {
            $validationRules['parent_id'] = 'nullable|exists:regions,id';
        } elseif ($type === 'subjects') {
            $validationRules['subject_category_id'] = 'nullable|exists:subject_categories,id';
            $validationRules['display_name'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($validationRules);
        $validated['is_active'] = $request->has('is_active');

        $option->update($validated);

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' updated successfully');
    }

    /**
     * Delete (soft delete) an option
     */
    public function destroyOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::findOrFail($id);
        
        $option->delete();

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' deleted successfully');
    }

    /**
     * Restore a soft-deleted option
     */
    public function restoreOption($type, $id)
    {
        if (!isset($this->optionModels[$type])) {
            abort(404, 'Option type not found');
        }

        $modelClass = $this->optionModels[$type];
        $option = $modelClass::withTrashed()->findOrFail($id);
        
        $option->restore();

        // Clear cache
        OptionsService::clearCache();

        return redirect()
            ->route('settings.options.index', $type)
            ->with('success', $this->optionLabels[$type] . ' restored successfully');
    }

    /**
     * Show database backup management page
     */
    public function showBackupPage()
    {
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (file_exists($backupPath)) {
            $files = glob($backupPath . '/*.sql');
            
            foreach ($files as $file) {
                $backups[] = [
                    'filename' => basename($file),
                    'size' => filesize($file),
                    'size_formatted' => $this->formatBytes(filesize($file)),
                    'created_at' => date('Y-m-d H:i:s', filemtime($file)),
                ];
            }

            // Sort by creation time, newest first
            usort($backups, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
        }

        $dbConfig = config('database.connections.' . config('database.default'));
        $databaseInfo = [
            'name' => $dbConfig['database'],
            'driver' => $dbConfig['driver'],
        ];

        return view('settings.database-backup', compact('backups', 'databaseInfo'));
    }

    /**
     * Create a new database backup
     */
    public function createBackup()
    {
        try {
            // Ensure backup directory exists
            $backupDir = storage_path('app/backups');
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $timestamp = date('Y-m-d_H-i-s');
            $filename = "database_backup_{$timestamp}.sql";
            $backupPath = storage_path('app/backups/' . $filename);

            // Get database configuration
            $dbConfig = config('database.connections.' . config('database.default'));
            $database = $dbConfig['database'];
            $username = $dbConfig['username'];
            $password = $dbConfig['password'];
            $host = $dbConfig['host'];
            $port = $dbConfig['port'] ?? '3306';

            // Try to find mysqldump
            $mysqldumpPath = $this->findMysqldump();

            if ($mysqldumpPath) {
                // Use mysqldump
                $command = sprintf(
                    '"%s" --user=%s --password=%s --host=%s --port=%s %s > "%s" 2>&1',
                    $mysqldumpPath,
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($database),
                    $backupPath
                );

                exec($command, $output, $returnCode);

                if ($returnCode !== 0) {
                    // mysqldump failed, fallback to Laravel export
                    $this->createLaravelBackup($backupPath);
                }
            } else {
                // mysqldump not found, use Laravel export
                $this->createLaravelBackup($backupPath);
            }

            // Verify backup was created
            if (!file_exists($backupPath) || filesize($backupPath) === 0) {
                throw new \Exception('Backup file was not created or is empty.');
            }

            return redirect()
                ->route('settings.database-backup')
                ->with('success', 'Database backup created successfully: ' . $filename);

        } catch (\Exception $e) {
            \Log::error('Database backup failed: ' . $e->getMessage());
            return redirect()
                ->route('settings.database-backup')
                ->with('error', 'Failed to create backup: ' . $e->getMessage());
        }
    }

    /**
     * Download a backup file
     */
    public function downloadBackup($filename)
    {
        // Sanitize filename to prevent path traversal
        $filename = basename($filename);
        $filePath = storage_path('app/backups/' . $filename);

        if (!file_exists($filePath)) {
            return redirect()
                ->route('settings.database-backup')
                ->with('error', 'Backup file not found.');
        }

        return response()->download($filePath);
    }

    /**
     * Delete a backup file
     */
    public function deleteBackup($filename)
    {
        // Sanitize filename to prevent path traversal
        $filename = basename($filename);
        $filePath = storage_path('app/backups/' . $filename);

        if (file_exists($filePath)) {
            unlink($filePath);
            return redirect()
                ->route('settings.database-backup')
                ->with('success', 'Backup deleted successfully.');
        }

        return redirect()
            ->route('settings.database-backup')
            ->with('error', 'Backup file not found.');
    }

    /**
     * Find mysqldump executable
     */
    private function findMysqldump()
    {
        // Common XAMPP paths on Windows
        $possiblePaths = [
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\xampp\\mysql\\bin\\mysqldump',
            'mysqldump.exe', // Check system PATH
            'mysqldump',     // Check system PATH
        ];

        foreach ($possiblePaths as $path) {
            // For paths without full directory, check if command exists in PATH
            if (strpos($path, '\\') === false && strpos($path, '/') === false) {
                $testCommand = sprintf('where %s 2>nul', $path);
                exec($testCommand, $output, $returnCode);
                if ($returnCode === 0 && !empty($output)) {
                    return trim($output[0]);
                }
            } else {
                // For full paths, check if file exists
                if (file_exists($path)) {
                    return $path;
                }
            }
        }

        return null;
    }

    /**
     * Create backup using Laravel (fallback method)
     */
    private function createLaravelBackup($backupPath)
    {
        $database = config('database.connections.' . config('database.default'))['database'];
        
        $sql = "-- Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: {$database}\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        // Get all tables
        $tables = \DB::select('SHOW TABLES');
        $tableKey = 'Tables_in_' . $database;

        foreach ($tables as $table) {
            $tableName = $table->$tableKey;
            
            // Get CREATE TABLE statement
            $createTable = \DB::select("SHOW CREATE TABLE `{$tableName}`");
            $sql .= "-- Table: {$tableName}\n";
            $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
            $sql .= $createTable[0]->{'Create Table'} . ";\n\n";

            // Get table data
            $rows = \DB::table($tableName)->get();
            
            if ($rows->count() > 0) {
                $sql .= "-- Data for table {$tableName}\n";
                
                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array)$row as $value) {
                        if (is_null($value)) {
                            $values[] = 'NULL';
                        } else {
                            $values[] = "'" . addslashes($value) . "'";
                        }
                    }
                    $sql .= "INSERT INTO `{$tableName}` VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        file_put_contents($backupPath, $sql);
    }

    /**
     * Format bytes to human-readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
