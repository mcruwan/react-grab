<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use App\Models\AppSetting;
use App\Models\PersonName;
use App\Models\Country;
use App\Services\OptionsService;
use App\Services\NameGeneratorService;

class SettingsController extends Controller
{
    /**
     * Model mapping for option types
     */
    private $optionModels = [
        // Academic Options
        'titles' => \App\Models\Title::class,
        'genders' => \App\Models\Gender::class,
        'academic-ranks' => \App\Models\AcademicRank::class,
        'regions' => \App\Models\Region::class,
        'countries' => \App\Models\Country::class,
        'subject-categories' => \App\Models\SubjectCategory::class,
        'subjects' => \App\Models\Subject::class,
        'subject-sub-specializations' => \App\Models\SubjectSubSpecialization::class,
        'job-classifications' => \App\Models\JobClassification::class,
        'social-engagement-options' => \App\Models\SocialEngagementOption::class,
        'academic-statuses' => \App\Models\AcademicStatus::class,
        'consent-statuses' => \App\Models\ConsentStatus::class,
        'university-types' => \App\Models\UniversityType::class,
        'university-statuses' => \App\Models\UniversityStatus::class,
        'university-data-sources' => \App\Models\UniversityDataSource::class,
        'research-output-levels' => \App\Models\ResearchOutputLevel::class,
        'email-statuses' => \App\Models\EmailStatus::class,
        'languages' => \App\Models\Language::class,
        // Employer Options
        'organization-sizes' => \App\Models\OrganizationSize::class,
        'industries' => \App\Models\Industry::class,
        'hiring-decision-levels' => \App\Models\HiringDecisionLevel::class,
        'recruitment-regions' => \App\Models\RecruitmentRegion::class,
        'graduate-business-programs' => \App\Models\GraduateBusinessProgram::class,
        'hiring-functions' => \App\Models\HiringFunction::class,
        'education-levels' => \App\Models\EducationLevel::class,
        'masters-graduation-timing' => \App\Models\MastersGraduationTiming::class,
        'occupational-categories' => \App\Models\OccupationalCategory::class,
        'role-categories' => \App\Models\RoleCategory::class,
        'employer-contact-statuses' => \App\Models\EmployerContactStatus::class,
        'employer-consent-statuses' => \App\Models\EmployerConsentStatus::class,
    ];

    /**
     * Display labels for option types
     */
    private $optionLabels = [
        // Academic Options
        'titles' => 'Titles',
        'genders' => 'Genders',
        'academic-ranks' => 'Academic Ranks',
        'regions' => 'Regions',
        'countries' => 'Countries',
        'subject-categories' => 'Subject Categories',
        'subjects' => 'Subjects',
        'subject-sub-specializations' => 'Subject Sub-Specializations',
        'job-classifications' => 'Job Classifications',
        'social-engagement-options' => 'Social Engagement Options',
        'academic-statuses' => 'Academic Statuses',
        'consent-statuses' => 'Consent Statuses',
        'university-types' => 'University Types',
        'university-statuses' => 'University Statuses',
        'university-data-sources' => 'University Data Sources',
        'research-output-levels' => 'Research Output Levels',
        'email-statuses' => 'Email Statuses',
        'languages' => 'Languages',
        // Employer Options
        'organization-sizes' => 'Organization Sizes',
        'industries' => 'Industries',
        'hiring-decision-levels' => 'Hiring Decision Levels',
        'recruitment-regions' => 'Recruitment Regions',
        'graduate-business-programs' => 'Graduate Business Programs',
        'hiring-functions' => 'Hiring Functions',
        'education-levels' => 'Education Levels',
        'masters-graduation-timing' => 'Masters Graduation Timing',
        'occupational-categories' => 'Occupational Categories',
        'role-categories' => 'Role Categories',
        'employer-contact-statuses' => 'Employer Contact Statuses',
        'employer-consent-statuses' => 'Employer Consent Statuses',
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
        // Get counts for each option type
        $optionCounts = [];
        foreach ($this->optionModels as $type => $modelClass) {
            try {
                $optionCounts[$type] = $modelClass::count();
            } catch (\Exception $e) {
                // Table may not exist yet if migrations haven't run
                $optionCounts[$type] = 0;
            }
        }
        
        // Get count for ranking providers (different model)
        $optionCounts['ranking-providers'] = \App\Models\RankingProvider::count();
        
        // Get count for person names
        $optionCounts['person-names'] = PersonName::count();
        
        return view('settings.dropdown-data', compact('optionCounts'));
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

        // Check if this model has parent-child relationship (for regions/subjects/sub-specializations)
        $hasParent = $type === 'regions' || $type === 'subjects' || $type === 'subject-sub-specializations';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = $modelClass::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        } elseif ($hasParent && $type === 'subject-sub-specializations') {
            $parentOptions = \App\Models\Subject::active()->ordered()->get();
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
        $hasParent = $type === 'regions' || $type === 'subjects' || $type === 'subject-sub-specializations';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        } elseif ($hasParent && $type === 'subject-sub-specializations') {
            $parentOptions = \App\Models\Subject::active()->ordered()->get();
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
        } elseif ($type === 'subject-sub-specializations') {
            $validationRules['subject_id'] = 'required|exists:subjects,id';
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
        $hasParent = $type === 'regions' || $type === 'subjects' || $type === 'subject-sub-specializations';
        
        // Get parent options if applicable
        $parentOptions = [];
        if ($hasParent && $type === 'regions') {
            $parentOptions = \App\Models\Region::whereNull('parent_id')->active()->ordered()->get();
        } elseif ($hasParent && $type === 'subjects') {
            $parentOptions = \App\Models\SubjectCategory::active()->ordered()->get();
        } elseif ($hasParent && $type === 'subject-sub-specializations') {
            $parentOptions = \App\Models\Subject::active()->ordered()->get();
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
        } elseif ($type === 'subject-sub-specializations') {
            $validationRules['subject_id'] = 'required|exists:subjects,id';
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
     * Get the backup storage path (uses persistent volume if configured)
     */
    private function getBackupPath()
    {
        return config('filesystems.disks.backups.root');
    }

    /**
     * Show database backup management page
     */
    public function showBackupPage()
    {
        $backupPath = $this->getBackupPath();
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
            $backupDir = $this->getBackupPath();
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }

            $timestamp = date('Y-m-d_H-i-s');
            $filename = "database_backup_{$timestamp}.sql";
            $backupPath = $backupDir . '/' . $filename;

            // Get database configuration
            $dbConfig = config('database.connections.' . config('database.default'));
            $driver = $dbConfig['driver'] ?? 'mysql';
            
            \Log::info("Creating database backup (Driver: {$driver})");

            // Handle SQLite differently
            if ($driver === 'sqlite') {
                \Log::info("Using SQLite backup method");
                $this->createLaravelBackup($backupPath);
            } else {
                // MySQL backup logic
                $database = $dbConfig['database'];
                $username = $dbConfig['username'];
                $password = $dbConfig['password'];
                $host = $dbConfig['host'];
                $port = $dbConfig['port'] ?? '3306';

                // Try to find mysqldump
                $mysqldumpPath = $this->findMysqldump();

                if ($mysqldumpPath) {
                    \Log::info("Using mysqldump for backup: {$mysqldumpPath}");
                    
                    // Use mysqldump with options for complete backup
                    $command = sprintf(
                        '"%s" --user=%s --password=%s --host=%s --port=%s --single-transaction --routines --triggers --events --add-drop-table --complete-insert --hex-blob --skip-lock-tables %s > "%s" 2>&1',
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
                        \Log::warning("mysqldump failed with return code {$returnCode}. Output: " . implode("\n", $output));
                        \Log::info("Falling back to Laravel backup method");
                        // mysqldump failed, fallback to Laravel export
                        $this->createLaravelBackup($backupPath);
                    } else {
                        \Log::info("Database backup created successfully using mysqldump");
                    }
                } else {
                    \Log::info("mysqldump not found, using Laravel backup method");
                    // mysqldump not found, use Laravel export
                    $this->createLaravelBackup($backupPath);
                }
            }

            // Verify backup was created
            if (!file_exists($backupPath) || filesize($backupPath) === 0) {
                throw new \Exception('Backup file was not created or is empty.');
            }

            return redirect()
                ->route('settings.database-backup')
                ->with('success', 'Database backup created successfully: ' . $filename)
                ->with('download_backup', $filename);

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
        $filePath = $this->getBackupPath() . '/' . $filename;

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
        $filePath = $this->getBackupPath() . '/' . $filename;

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
        $dbConfig = config('database.connections.' . config('database.default'));
        $database = $dbConfig['database'];
        $driver = $dbConfig['driver'] ?? 'mysql';
        $isSqlite = ($driver === 'sqlite');
        
        $sql = "-- Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: {$database}\n";
        $sql .= "-- Driver: {$driver}\n";
        $sql .= "-- Laravel Backup Method\n\n";
        
        if (!$isSqlite) {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
            $sql .= "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n";
            $sql .= "SET AUTOCOMMIT=0;\n";
            $sql .= "START TRANSACTION;\n\n";
        } else {
            $sql .= "PRAGMA foreign_keys=OFF;\n";
            $sql .= "BEGIN TRANSACTION;\n\n";
        }

        \Log::info("Creating Laravel backup for database: {$database} (Driver: {$driver})");

        // Get all tables
        if ($isSqlite) {
            $tables = \DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name");
        } else {
            $tables = \DB::select('SHOW TABLES');
        }
        
        $tableCount = 0;
        $rowCount = 0;

        foreach ($tables as $table) {
            // Get table name based on driver
            if ($isSqlite) {
                $tableName = $table->name;
            } else {
                $tableKey = 'Tables_in_' . $database;
                $tableName = $table->$tableKey;
            }
            
            $tableCount++;
            
            \Log::info("Backing up table: {$tableName}");
            
            // Get CREATE TABLE statement
            if ($isSqlite) {
                $createTable = \DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name=?", [$tableName]);
                if (!empty($createTable) && isset($createTable[0]->sql)) {
                    $sql .= "-- --------------------------------------------------------\n";
                    $sql .= "-- Table structure for table `{$tableName}`\n";
                    $sql .= "-- --------------------------------------------------------\n\n";
                    $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    $sql .= $createTable[0]->sql . ";\n\n";
                }
            } else {
                $createTable = \DB::select("SHOW CREATE TABLE `{$tableName}`");
                $sql .= "-- --------------------------------------------------------\n";
                $sql .= "-- Table structure for table `{$tableName}`\n";
                $sql .= "-- --------------------------------------------------------\n\n";
                $sql .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $sql .= $createTable[0]->{'Create Table'} . ";\n\n";
            }

            // Get table data
            $rows = \DB::table($tableName)->get();
            
            if ($rows->count() > 0) {
                $sql .= "-- --------------------------------------------------------\n";
                $sql .= "-- Dumping data for table `{$tableName}`\n";
                $sql .= "-- --------------------------------------------------------\n\n";
                
                // Get column names for complete insert
                if ($isSqlite) {
                    $columns = \DB::select("PRAGMA table_info(`{$tableName}`)");
                    $columnNames = array_map(function($col) {
                        return "`{$col->name}`";
                    }, $columns);
                } else {
                    $columns = \DB::select("SHOW COLUMNS FROM `{$tableName}`");
                    $columnNames = array_map(function($col) {
                        return "`{$col->Field}`";
                    }, $columns);
                }
                
                foreach ($rows as $row) {
                    $values = [];
                    foreach ((array)$row as $value) {
                        if (is_null($value)) {
                            $values[] = 'NULL';
                        } else {
                            // Properly escape the value
                            $escaped = str_replace(
                                ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                                ["\\\\", "\\0", "\\n", "\\r", "\\'", '\\"', "\\Z"],
                                $value
                            );
                            $values[] = "'" . $escaped . "'";
                        }
                    }
                    $sql .= "INSERT INTO `{$tableName}` (" . implode(', ', $columnNames) . ") VALUES (" . implode(', ', $values) . ");\n";
                    $rowCount++;
                }
                $sql .= "\n";
            }
        }

        if ($isSqlite) {
            $sql .= "COMMIT;\n";
            $sql .= "PRAGMA foreign_keys=ON;\n";
        } else {
            $sql .= "COMMIT;\n";
            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        }

        file_put_contents($backupPath, $sql);
        
        \Log::info("Laravel backup completed: {$tableCount} tables, {$rowCount} rows");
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

    /**
     * Restore database from an existing backup file
     */
    public function restoreBackup($filename)
    {
        \Log::info("=== RESTORE BACKUP REQUEST RECEIVED ===");
        \Log::info("Filename parameter: {$filename}");
        
        try {
            // Sanitize filename to prevent path traversal
            $filename = basename($filename);
            $filePath = $this->getBackupPath() . '/' . $filename;

            \Log::info("Sanitized filename: {$filename}");
            \Log::info("Full file path: {$filePath}");
            \Log::info("File exists: " . (file_exists($filePath) ? 'YES' : 'NO'));

            if (!file_exists($filePath)) {
                \Log::warning("Backup file not found, returning error redirect");
                return redirect()
                    ->route('settings.database-backup')
                    ->with('error', 'Backup file not found: ' . $filename);
            }

            \Log::info("Starting database restore from existing backup: {$filename}");

            // Get table count before restore
            $tablesBefore = $this->getTableCount();
            \Log::info("Table count BEFORE restore: {$tablesBefore}");

            $this->executeRestore($filePath);
            \Log::info("executeRestore completed without exception");

            // Verify restore by checking tables exist
            $tablesAfter = $this->getTableCount();
            \Log::info("Table count AFTER restore: {$tablesAfter}");
            \Log::info("Database restore completed successfully from: {$filename}");

            $successMessage = "✅ Database restored successfully from: {$filename}. Restored {$tablesAfter} tables.";
            \Log::info("Setting success message: {$successMessage}");
            \Log::info("About to redirect to: " . route('settings.database-backup'));

            return redirect()
                ->route('settings.database-backup')
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            \Log::error('=== DATABASE RESTORE FAILED ===');
            \Log::error('Error message: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $errorMessage = 'Failed to restore backup: ' . $e->getMessage();
            \Log::info("Setting error message: {$errorMessage}");
            
            return redirect()
                ->route('settings.database-backup')
                ->with('error', $errorMessage);
        }
    }

    /**
     * Upload and restore a database backup
     */
    public function uploadAndRestore(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:sql|max:102400', // max 100MB
        ]);

        $tempPath = null;

        try {
            $file = $request->file('backup_file');
            $originalName = $file->getClientOriginalName();
            $fileSize = $file->getSize();
            
            \Log::info("Starting database restore from uploaded file: {$originalName} ({$fileSize} bytes)");
            
            // Ensure backup directory exists
            $backupDir = $this->getBackupPath();
            if (!file_exists($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            
            // Store uploaded file temporarily
            $tempPath = $backupDir . '/temp_restore_' . time() . '.sql';
            $file->move($backupDir, basename($tempPath));
            
            \Log::info("Uploaded file saved to: {$tempPath}");

            // Verify file was uploaded successfully
            if (!file_exists($tempPath)) {
                throw new \Exception("Failed to save uploaded file");
            }

            if (filesize($tempPath) === 0) {
                throw new \Exception("Uploaded file is empty");
            }

            // Get table count before restore
            $tablesBefore = $this->getTableCount();
            
            // Execute restore
            $this->executeRestore($tempPath);

            // Verify restore by checking tables exist
            $tablesAfter = $this->getTableCount();
            \Log::info("Tables before restore: {$tablesBefore}, after restore: {$tablesAfter}");

            // Delete temporary file
            if (file_exists($tempPath)) {
                unlink($tempPath);
                \Log::info("Temporary restore file cleaned up");
            }

            \Log::info("Database restore completed successfully from uploaded file: {$originalName}");

            return redirect()
                ->route('settings.database-backup')
                ->with('success', "✅ Database restored successfully from: {$originalName}. Restored {$tablesAfter} tables.");

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Re-throw validation exceptions so Laravel handles them properly
            throw $e;
        } catch (\Exception $e) {
            \Log::error('Database upload restore failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            
            // Clean up temp file on error
            if ($tempPath && file_exists($tempPath)) {
                unlink($tempPath);
                \Log::info("Temporary restore file cleaned up after error");
            }

            return redirect()
                ->route('settings.database-backup')
                ->with('error', 'Failed to restore from uploaded file: ' . $e->getMessage());
        }
    }

    /**
     * Get table count for the current database driver
     */
    private function getTableCount()
    {
        $driver = config('database.default');
        $connection = config("database.connections.{$driver}.driver");
        
        if ($connection === 'sqlite') {
            $tables = \DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            return count($tables);
        } else {
            // MySQL and other databases
            return count(\DB::select('SHOW TABLES'));
        }
    }

    /**
     * Execute database restore from SQL file
     */
    private function executeRestore($sqlFilePath)
    {
        if (!file_exists($sqlFilePath)) {
            throw new \Exception("SQL file not found: {$sqlFilePath}");
        }

        if (filesize($sqlFilePath) === 0) {
            throw new \Exception("SQL file is empty");
        }

        // Get database configuration
        $dbConfig = config('database.connections.' . config('database.default'));
        $driver = $dbConfig['driver'] ?? 'mysql';
        
        \Log::info("Starting database restore from: {$sqlFilePath} (Driver: {$driver})");

        // Handle SQLite differently
        if ($driver === 'sqlite') {
            \Log::info("Using SQLite restore method");
            $this->executeLaravelRestore($sqlFilePath);
            \Log::info("Database restored successfully using SQLite method");
            return;
        }

        // MySQL restore logic
        $database = $dbConfig['database'];
        $username = $dbConfig['username'];
        $password = $dbConfig['password'];
        $host = $dbConfig['host'];
        $port = $dbConfig['port'] ?? '3306';

        // Try to find mysql client
        $mysqlPath = $this->findMysql();

        if ($mysqlPath) {
            \Log::info("Using mysql command line client for restore: {$mysqlPath}");
            
            // Use mysql command line client
            $command = sprintf(
                '"%s" --user=%s --password=%s --host=%s --port=%s --force %s < "%s" 2>&1',
                $mysqlPath,
                escapeshellarg($username),
                escapeshellarg($password),
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($database),
                $sqlFilePath
            );

            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                $errorOutput = implode("\n", $output);
                \Log::warning("mysql command failed with return code {$returnCode}. Output: " . $errorOutput);
                \Log::info("Falling back to Laravel execution method");
                
                // mysql command failed, fallback to Laravel execution
                try {
                    $this->executeLaravelRestore($sqlFilePath);
                    \Log::info("Database restored successfully using Laravel method (fallback)");
                } catch (\Exception $e) {
                    \Log::error("Laravel restore method also failed: " . $e->getMessage());
                    throw new \Exception("Database restore failed. MySQL error: {$errorOutput}. Laravel fallback error: " . $e->getMessage());
                }
            } else {
                \Log::info("Database restored successfully using mysql command");
            }
        } else {
            \Log::info("mysql command not found, using Laravel execution method");
            // mysql command not found, use Laravel execution
            $this->executeLaravelRestore($sqlFilePath);
            \Log::info("Database restored successfully using Laravel method");
        }
    }

    /**
     * Find mysql executable
     */
    private function findMysql()
    {
        // Common XAMPP paths on Windows
        $possiblePaths = [
            'C:\\xampp\\mysql\\bin\\mysql.exe',
            'C:\\xampp\\mysql\\bin\\mysql',
            'mysql.exe', // Check system PATH
            'mysql',     // Check system PATH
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
     * Execute restore using Laravel (fallback method)
     */
    private function executeLaravelRestore($sqlFilePath)
    {
        // Read SQL file
        $sql = file_get_contents($sqlFilePath);
        
        if (empty($sql)) {
            throw new \Exception('SQL file is empty');
        }

        // Parse SQL file properly to handle multi-line statements
        $statements = $this->parseSqlFile($sql);
        
        // Get database driver
        $dbConfig = config('database.connections.' . config('database.default'));
        $driver = $dbConfig['driver'] ?? 'mysql';
        $isSqlite = ($driver === 'sqlite');

        try {
            // Disable foreign key checks (database-specific)
            if ($isSqlite) {
                \DB::statement('PRAGMA foreign_keys = OFF');
            } else {
                \DB::statement('SET FOREIGN_KEY_CHECKS=0');
                \DB::statement('SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO"');
                \DB::statement('SET AUTOCOMMIT=0');
            }
            
            \Log::info("Restoring database: " . count($statements) . " statements to execute");
            
            $executedCount = 0;
            foreach ($statements as $statement) {
                $trimmed = trim($statement);
                if (!empty($trimmed)) {
                    try {
                        \DB::statement($trimmed);
                        $executedCount++;
                    } catch (\Exception $e) {
                        // Log the error but continue with other statements
                        \Log::warning("Failed to execute statement: " . substr($trimmed, 0, 100) . "... Error: " . $e->getMessage());
                        // For critical errors (table creation, etc), throw exception
                        if (stripos($trimmed, 'CREATE TABLE') !== false || stripos($trimmed, 'DROP TABLE') !== false) {
                            throw $e;
                        }
                    }
                }
            }
            
            // Commit all changes (database-specific)
            if (!$isSqlite) {
                \DB::statement('COMMIT');
            }
            
            // Re-enable foreign key checks
            if ($isSqlite) {
                \DB::statement('PRAGMA foreign_keys = ON');
            } else {
                \DB::statement('SET FOREIGN_KEY_CHECKS=1');
            }
            
            \Log::info("Database restore completed: {$executedCount} statements executed successfully");
            
        } catch (\Exception $e) {
            if (!$isSqlite) {
                \DB::statement('ROLLBACK');
                \DB::statement('SET FOREIGN_KEY_CHECKS=1');
            } else {
                \DB::statement('PRAGMA foreign_keys = ON');
            }
            throw new \Exception('Failed to execute SQL: ' . $e->getMessage());
        }
    }

    /**
     * Parse SQL file into individual statements
     * Handles multi-line statements, comments, and delimiters properly
     */
    private function parseSqlFile($sql)
    {
        $statements = [];
        $currentStatement = '';
        $inString = false;
        $stringChar = '';
        $inComment = false;
        $commentType = '';
        
        $lines = explode("\n", $sql);
        
        foreach ($lines as $line) {
            $line = rtrim($line);
            
            // Skip empty lines
            if (empty($line)) {
                continue;
            }
            
            // Handle single-line comments
            if (!$inString && (substr($line, 0, 2) === '--' || substr($line, 0, 1) === '#')) {
                continue;
            }
            
            // Handle multi-line comment start
            if (!$inString && substr($line, 0, 2) === '/*') {
                $inComment = true;
                $commentType = 'multi';
            }
            
            // Handle multi-line comment end
            if ($inComment && strpos($line, '*/') !== false) {
                $inComment = false;
                continue;
            }
            
            // Skip if in comment
            if ($inComment) {
                continue;
            }
            
            // Process the line character by character
            $len = strlen($line);
            for ($i = 0; $i < $len; $i++) {
                $char = $line[$i];
                $nextChar = ($i + 1 < $len) ? $line[$i + 1] : '';
                
                // Handle string start/end
                if (($char === '"' || $char === "'") && ($i === 0 || $line[$i - 1] !== '\\')) {
                    if (!$inString) {
                        $inString = true;
                        $stringChar = $char;
                    } elseif ($char === $stringChar) {
                        $inString = false;
                        $stringChar = '';
                    }
                }
                
                $currentStatement .= $char;
                
                // Check for statement end (semicolon outside of string)
                if ($char === ';' && !$inString) {
                    $stmt = trim($currentStatement);
                    if (!empty($stmt) && $stmt !== ';') {
                        $statements[] = $stmt;
                    }
                    $currentStatement = '';
                }
            }
            
            // Add newline to preserve formatting for multi-line statements
            if (!empty($currentStatement)) {
                $currentStatement .= "\n";
            }
        }
        
        // Add any remaining statement
        $finalStmt = trim($currentStatement);
        if (!empty($finalStmt) && $finalStmt !== ';') {
            $statements[] = $finalStmt;
        }
        
        return $statements;
    }

    // =========================================================================
    // API SETTINGS
    // =========================================================================

    /**
     * Show API settings page.
     */
    public function apiSettings()
    {
        $openrouterKey = AppSetting::getValue('openrouter_api_key');
        $enabledModels = AppSetting::getValue('enabled_ai_models', []);
        $isConfigured = !empty($openrouterKey);

        return view('settings.api-settings', compact('openrouterKey', 'enabledModels', 'isConfigured'));
    }

    /**
     * Get enabled AI models for use in other parts of the application.
     * This endpoint is accessible to all authenticated users.
     */
    public function getEnabledModels()
    {
        $enabledModels = AppSetting::getValue('enabled_ai_models', []);
        
        // Ensure we have an array
        if (is_string($enabledModels)) {
            $enabledModels = json_decode($enabledModels, true) ?? [];
        }
        
        return response()->json([
            'success' => true,
            'models' => $enabledModels,
        ]);
    }

    /**
     * Fetch available models from OpenRouter API.
     */
    public function fetchModels()
    {
        $apiKey = AppSetting::getValue('openrouter_api_key');

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'API key not configured',
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data',
            ])->get('https://openrouter.ai/api/v1/models');

            if ($response->successful()) {
                $data = $response->json();
                $models = collect($data['data'] ?? [])
                    ->map(function ($model) {
                        // Format pricing
                        $promptPrice = floatval($model['pricing']['prompt'] ?? 0) * 1000000;
                        $completionPrice = floatval($model['pricing']['completion'] ?? 0) * 1000000;
                        
                        return [
                            'id' => $model['id'],
                            'name' => $model['name'] ?? $model['id'],
                            'description' => $model['description'] ?? '',
                            'context_length' => $model['context_length'] ?? 0,
                            'pricing' => [
                                'prompt' => '$' . number_format($promptPrice, 2) . '/1M tokens',
                                'completion' => '$' . number_format($completionPrice, 2) . '/1M tokens',
                            ],
                            'provider' => explode('/', $model['id'])[0] ?? 'unknown',
                        ];
                    })
                    ->sortBy('name')
                    ->values()
                    ->all();

                return response()->json([
                    'success' => true,
                    'models' => $models,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch models: ' . ($response->json()['error']['message'] ?? 'Unknown error'),
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Save API settings.
     */
    public function saveApiSettings(Request $request)
    {
        $validated = $request->validate([
            'openrouter_api_key' => 'nullable|string|max:500',
            'enabled_models' => 'nullable|string', // JSON string of model objects
        ]);

        // Save OpenRouter API key (encrypted) - only update if a new key is provided (not masked)
        $apiKey = $request->input('openrouter_api_key');
        if (!empty($apiKey) && !str_starts_with($apiKey, '••••')) {
            AppSetting::setValue('openrouter_api_key', $apiKey, [
                'type' => 'encrypted',
                'group' => 'api',
                'label' => 'OpenRouter API Key',
                'description' => 'API key for OpenRouter AI services',
            ]);
        }

        // Save enabled AI models (parse JSON string)
        $enabledModels = [];
        if (!empty($validated['enabled_models'])) {
            $enabledModels = json_decode($validated['enabled_models'], true) ?? [];
        }
        
        AppSetting::setValue('enabled_ai_models', $enabledModels, [
            'type' => 'json',
            'group' => 'api',
            'label' => 'Enabled AI Models',
            'description' => 'AI models available for use in the application',
        ]);

        return redirect()
            ->route('settings.api')
            ->with('success', 'API settings saved successfully.');
    }

    /**
     * Test OpenRouter API connection.
     */
    public function testApiConnection()
    {
        $apiKey = AppSetting::getValue('openrouter_api_key');

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'No API key configured.',
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data',
            ])->get('https://openrouter.ai/api/v1/auth/key');

            if ($response->successful()) {
                $data = $response->json();
                return response()->json([
                    'success' => true,
                    'message' => 'API connection successful!',
                    'data' => [
                        'credits' => $data['data']['limit'] ?? 'Unknown',
                        'usage' => $data['data']['usage'] ?? 0,
                    ],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'API returned error: ' . ($response->json()['error']['message'] ?? 'Unknown error'),
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Test a specific AI model with a simple prompt.
     */
    public function testModel(Request $request)
    {
        $apiKey = AppSetting::getValue('openrouter_api_key');

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'No API key configured.',
            ]);
        }

        $modelId = $request->input('model_id');
        if (empty($modelId)) {
            return response()->json([
                'success' => false,
                'message' => 'No model ID provided.',
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data',
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $modelId,
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => 'Say "Hello! I am working correctly." in exactly 10 words or less.',
                    ],
                ],
                'max_tokens' => 50,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? 'No response content';
                
                return response()->json([
                    'success' => true,
                    'message' => 'Model responded successfully!',
                    'response' => $content,
                ]);
            } else {
                $error = $response->json();
                return response()->json([
                    'success' => false,
                    'message' => $error['error']['message'] ?? 'Model returned an error',
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Request failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Delete API key.
     */
    public function deleteApiKey()
    {
        AppSetting::where('key', 'openrouter_api_key')->delete();
        AppSetting::clearCache();

        return redirect()
            ->route('settings.api')
            ->with('success', 'API key deleted successfully.');
    }

    // =========================================================================
    // SENTRY SETTINGS
    // =========================================================================

    /**
     * Show Sentry settings page.
     */
    public function sentrySettings(Request $request)
    {
        // If this is an AJAX request to reveal the DSN, return it
        if ($request->ajax() && $request->has('reveal_dsn')) {
            $sentryDsn = AppSetting::getValue('sentry_dsn');
            return response()->json([
                'dsn' => $sentryDsn
            ]);
        }

        // Backend settings
        $sentryEnabled = AppSetting::getValue('sentry_enabled', false);
        $sentryDsn = AppSetting::getValue('sentry_dsn');
        $sentryEnvironment = AppSetting::getValue('sentry_environment', 'production');
        $sentryTracesSampleRate = AppSetting::getValue('sentry_traces_sample_rate', '0.1');
        $sentryLogLevel = AppSetting::getValue('sentry_log_level', 'error');
        $isConfigured = !empty($sentryDsn);

        // Frontend settings
        $sentryFrontendEnabled = AppSetting::getValue('sentry_frontend_enabled', false);
        $sentryFrontendLoaderUrl = AppSetting::getValue('sentry_frontend_loader_url');
        $sentryFrontendTracesSampleRate = AppSetting::getValue('sentry_frontend_traces_sample_rate', '1.0');
        $sentryFrontendReplaysSessionSampleRate = AppSetting::getValue('sentry_frontend_replays_session_sample_rate', '0.1');
        $sentryFrontendReplaysOnErrorSampleRate = AppSetting::getValue('sentry_frontend_replays_on_error_sample_rate', '1.0');
        $isFrontendConfigured = !empty($sentryFrontendLoaderUrl);

        return view('settings.sentry-settings', compact(
            'sentryEnabled',
            'sentryDsn',
            'sentryEnvironment',
            'sentryTracesSampleRate',
            'sentryLogLevel',
            'isConfigured',
            'sentryFrontendEnabled',
            'sentryFrontendLoaderUrl',
            'sentryFrontendTracesSampleRate',
            'sentryFrontendReplaysSessionSampleRate',
            'sentryFrontendReplaysOnErrorSampleRate',
            'isFrontendConfigured'
        ));
    }

    /**
     * Save Sentry settings.
     */
    public function saveSentrySettings(Request $request)
    {
        $validated = $request->validate([
            'sentry_enabled' => 'nullable|in:0,1',
            'sentry_dsn' => 'nullable|string|max:500',
            'sentry_environment' => 'nullable|string|max:100',
            'sentry_traces_sample_rate' => 'nullable|numeric|min:0|max:1',
            'sentry_log_level' => 'nullable|string|in:debug,info,notice,warning,error,critical,alert,emergency',
            'sentry_frontend_enabled' => 'nullable|in:0,1',
            'sentry_frontend_loader_url' => 'nullable|string|max:500',
            'sentry_frontend_traces_sample_rate' => 'nullable|numeric|min:0|max:1',
            'sentry_frontend_replays_session_sample_rate' => 'nullable|numeric|min:0|max:1',
            'sentry_frontend_replays_on_error_sample_rate' => 'nullable|numeric|min:0|max:1',
        ]);

        // Save backend enabled/disabled toggle
        $isEnabled = $request->input('sentry_enabled') === '1';
        AppSetting::setValue('sentry_enabled', $isEnabled, [
            'type' => 'boolean',
            'group' => 'sentry',
            'label' => 'Sentry Backend Enabled',
            'description' => 'Enable or disable Sentry backend error reporting',
        ]);

        // Save backend DSN (encrypted)
        $dsn = $request->input('sentry_dsn');
        if (!empty($dsn) && !str_starts_with($dsn, '••••')) {
            AppSetting::setValue('sentry_dsn', $dsn, [
                'type' => 'encrypted',
                'group' => 'sentry',
                'label' => 'Sentry Backend DSN',
                'description' => 'Sentry Data Source Name for backend error reporting',
            ]);
        }

        // Save environment
        if ($request->filled('sentry_environment')) {
            AppSetting::setValue('sentry_environment', $validated['sentry_environment'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Sentry Environment',
                'description' => 'Environment name for Sentry (production, staging, etc.)',
            ]);
        }

        // Save backend traces sample rate
        if ($request->filled('sentry_traces_sample_rate')) {
            AppSetting::setValue('sentry_traces_sample_rate', $validated['sentry_traces_sample_rate'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Backend Traces Sample Rate',
                'description' => 'Backend performance monitoring sample rate (0.0 to 1.0)',
            ]);
        }

        // Save log level
        if ($request->filled('sentry_log_level')) {
            AppSetting::setValue('sentry_log_level', $validated['sentry_log_level'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Log Level',
                'description' => 'Minimum log level to send to Sentry',
            ]);
        }

        // Save frontend enabled/disabled toggle
        $isFrontendEnabled = $request->input('sentry_frontend_enabled') === '1';
        AppSetting::setValue('sentry_frontend_enabled', $isFrontendEnabled, [
            'type' => 'boolean',
            'group' => 'sentry',
            'label' => 'Sentry Frontend Enabled',
            'description' => 'Enable or disable Sentry frontend error reporting',
        ]);

        // Save frontend loader URL
        $loaderUrl = $request->input('sentry_frontend_loader_url');
        if (!empty($loaderUrl)) {
            AppSetting::setValue('sentry_frontend_loader_url', $loaderUrl, [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Sentry Frontend Loader URL',
                'description' => 'JavaScript loader script URL from Sentry',
            ]);
        }

        // Save frontend traces sample rate
        if ($request->filled('sentry_frontend_traces_sample_rate')) {
            AppSetting::setValue('sentry_frontend_traces_sample_rate', $validated['sentry_frontend_traces_sample_rate'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Frontend Traces Sample Rate',
                'description' => 'Frontend performance monitoring sample rate (0.0 to 1.0)',
            ]);
        }

        // Save frontend replays session sample rate
        if ($request->filled('sentry_frontend_replays_session_sample_rate')) {
            AppSetting::setValue('sentry_frontend_replays_session_sample_rate', $validated['sentry_frontend_replays_session_sample_rate'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Frontend Session Replay Sample Rate',
                'description' => 'Percentage of sessions to record (0.0 to 1.0)',
            ]);
        }

        // Save frontend replays on error sample rate
        if ($request->filled('sentry_frontend_replays_on_error_sample_rate')) {
            AppSetting::setValue('sentry_frontend_replays_on_error_sample_rate', $validated['sentry_frontend_replays_on_error_sample_rate'], [
                'type' => 'string',
                'group' => 'sentry',
                'label' => 'Frontend Error Replay Sample Rate',
                'description' => 'Percentage of error sessions to record (0.0 to 1.0)',
            ]);
        }

        return redirect()
            ->route('settings.sentry')
            ->with('success', 'Sentry settings saved successfully. Backend changes take effect on next request, frontend changes take effect immediately.');
    }

    /**
     * Test Sentry connection by sending a test exception.
     */
    public function testSentryConnection()
    {
        $sentryEnabled = AppSetting::getValue('sentry_enabled', false);
        $sentryDsn = AppSetting::getValue('sentry_dsn');

        if (empty($sentryDsn)) {
            return response()->json([
                'success' => false,
                'message' => 'Sentry DSN is not configured. Please add your DSN first.',
            ]);
        }

        try {
            // Reinitialize Sentry with current settings from database
            $sentryEnvironment = AppSetting::getValue('sentry_environment', config('app.env'));
            $tracesSampleRate = (float) AppSetting::getValue('sentry_traces_sample_rate', 0.0);
            
            \Sentry\init([
                'dsn' => $sentryDsn,
                'environment' => $sentryEnvironment,
                'traces_sample_rate' => $tracesSampleRate,
            ]);

            // Send a test message to Sentry
            \Sentry\captureMessage('Test message from SS Data application - Sentry integration is working!', \Sentry\Severity::info());
            
            // Also capture a test exception
            try {
                throw new \Exception('Test exception from SS Data - This is a test to verify Sentry error reporting is working correctly.');
            } catch (\Exception $e) {
                \Sentry\captureException($e);
            }

            // Important: Flush the events to ensure they're sent immediately
            $client = \Sentry\SentrySdk::getCurrentHub()->getClient();
            if ($client) {
                $client->flush(2); // Wait up to 2 seconds for events to be sent
            }

            return response()->json([
                'success' => true,
                'message' => 'Test events sent to Sentry successfully! Check your Sentry dashboard in a few seconds.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Sentry test failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test to Sentry: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Show frontend Sentry test page.
     */
    public function showSentryFrontendTest()
    {
        $sentryFrontendEnabled = AppSetting::getValue('sentry_frontend_enabled', false);
        $sentryFrontendLoaderUrl = AppSetting::getValue('sentry_frontend_loader_url');
        $sentryFrontendTracesSampleRate = (float) AppSetting::getValue('sentry_frontend_traces_sample_rate', 1.0);
        $sentryFrontendReplaysSessionSampleRate = (float) AppSetting::getValue('sentry_frontend_replays_session_sample_rate', 0.1);
        $sentryFrontendReplaysOnErrorSampleRate = (float) AppSetting::getValue('sentry_frontend_replays_on_error_sample_rate', 1.0);

        if (empty($sentryFrontendLoaderUrl)) {
            return view('settings.sentry-frontend-test-error');
        }

        return view('settings.sentry-frontend-test', compact(
            'sentryFrontendLoaderUrl',
            'sentryFrontendTracesSampleRate',
            'sentryFrontendReplaysSessionSampleRate',
            'sentryFrontendReplaysOnErrorSampleRate'
        ));
    }

    // =========================================================================
    // NAMES DATABASE MANAGEMENT
    // =========================================================================

    /**
     * List all names with filtering.
     */
    public function listNames(Request $request)
    {
        $query = PersonName::withTrashed();

        // Apply filters
        if ($request->filled('country')) {
            $query->byCountry($request->country);
        }
        if ($request->filled('gender')) {
            $query->byGender($request->gender);
        }
        if ($request->filled('source')) {
            $query->bySource($request->source);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('given_name', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%");
            });
        }

        $names = $query->orderBy('country_code')
            ->orderBy('given_name')
            ->paginate(50)
            ->withQueryString();

        // Get countries for filter dropdown
        $countries = Country::active()->ordered()->get();

        // Get statistics
        $stats = [
            'total' => PersonName::count(),
            'active' => PersonName::active()->count(),
            'by_country' => PersonName::getCountByCountry(),
            'by_gender' => PersonName::active()
                ->selectRaw('gender, COUNT(*) as count')
                ->groupBy('gender')
                ->pluck('count', 'gender')
                ->toArray(),
            'by_source' => PersonName::active()
                ->selectRaw('source, COUNT(*) as count')
                ->groupBy('source')
                ->pluck('count', 'source')
                ->toArray(),
        ];

        return view('settings.names.index', compact('names', 'countries', 'stats'));
    }

    /**
     * Show form to create a new name.
     */
    public function createName()
    {
        $countries = Country::active()->ordered()->get();
        return view('settings.names.create', compact('countries'));
    }

    /**
     * Store a new name.
     */
    public function storeName(Request $request)
    {
        $validated = $request->validate([
            'given_name' => 'required|string|max:100',
            'family_name' => 'required|string|max:100',
            'country_code' => 'required|string|size:2|exists:countries,code',
            'gender' => 'required|in:male,female,unisex',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['source'] = 'manual';

        // Check for duplicates
        $exists = PersonName::where('given_name', $validated['given_name'])
            ->where('family_name', $validated['family_name'])
            ->where('country_code', $validated['country_code'])
            ->where('gender', $validated['gender'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['given_name' => 'This name already exists for the selected country and gender.']);
        }

        PersonName::create($validated);

        return redirect()
            ->route('settings.names.index')
            ->with('success', 'Name added successfully.');
    }

    /**
     * Show form to edit a name.
     */
    public function editName($id)
    {
        $name = PersonName::withTrashed()->findOrFail($id);
        $countries = Country::active()->ordered()->get();
        return view('settings.names.edit', compact('name', 'countries'));
    }

    /**
     * Update a name.
     */
    public function updateName(Request $request, $id)
    {
        $name = PersonName::withTrashed()->findOrFail($id);

        $validated = $request->validate([
            'given_name' => 'required|string|max:100',
            'family_name' => 'required|string|max:100',
            'country_code' => 'required|string|size:2|exists:countries,code',
            'gender' => 'required|in:male,female,unisex',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Check for duplicates (excluding current record)
        $exists = PersonName::where('given_name', $validated['given_name'])
            ->where('family_name', $validated['family_name'])
            ->where('country_code', $validated['country_code'])
            ->where('gender', $validated['gender'])
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['given_name' => 'This name already exists for the selected country and gender.']);
        }

        $name->update($validated);

        return redirect()
            ->route('settings.names.index')
            ->with('success', 'Name updated successfully.');
    }

    /**
     * Delete (soft delete) a name.
     */
    public function destroyName($id)
    {
        $name = PersonName::findOrFail($id);
        $name->delete();

        return redirect()
            ->route('settings.names.index')
            ->with('success', 'Name deleted successfully.');
    }

    /**
     * Restore a soft-deleted name.
     */
    public function restoreName($id)
    {
        $name = PersonName::withTrashed()->findOrFail($id);
        $name->restore();

        return redirect()
            ->route('settings.names.index')
            ->with('success', 'Name restored successfully.');
    }

    /**
     * Permanently delete multiple names (bulk delete).
     */
    public function bulkDeleteNames(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'required|integer',
        ]);

        try {
            // Use forceDelete to permanently remove from database (including soft-deleted)
            $deletedCount = PersonName::withTrashed()
                ->whereIn('id', $validated['ids'])
                ->forceDelete();

            return response()->json([
                'success' => true,
                'deleted' => $deletedCount,
                'message' => "{$deletedCount} name(s) permanently deleted.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete names: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show bulk name generation form.
     */
    public function showGenerateNames(NameGeneratorService $nameGenerator)
    {
        $countries = Country::active()->ordered()->get();
        $countsByCountry = PersonName::getCountByCountry();
        $isApiConfigured = !empty(AppSetting::getValue('openrouter_api_key'));
        $enabledModels = AppSetting::getValue('enabled_ai_models', []);
        
        // Initialize prompts in database if they don't exist yet
        $generatePrompt = AppSetting::getValue('name_generator_prompt');
        if (empty($generatePrompt)) {
            Log::info('First-time initialization: Saving default generate prompt to database');
            $generatePrompt = $nameGenerator->getDefaultGeneratePrompt();
            AppSetting::setValue('name_generator_prompt', $generatePrompt);
        } else {
            // Check if prompt has the new {nameStyle} placeholder, if not, update it
            if (!str_contains($generatePrompt, '{nameStyle}')) {
                Log::info('Updating generate prompt to include {nameStyle} placeholder');
                $generatePrompt = $nameGenerator->getDefaultGeneratePrompt();
                AppSetting::setValue('name_generator_prompt', $generatePrompt);
            } else {
                Log::debug('Loaded generate prompt from database', ['length' => strlen($generatePrompt)]);
            }
        }
        
        $searchPrompt = AppSetting::getValue('name_generator_search_prompt');
        if (empty($searchPrompt)) {
            Log::info('First-time initialization: Saving default search prompt to database');
            $searchPrompt = $nameGenerator->getDefaultSearchPrompt();
            AppSetting::setValue('name_generator_search_prompt', $searchPrompt);
        } else {
            // Check if prompt has the new {nameStyle} placeholder, if not, update it
            if (!str_contains($searchPrompt, '{nameStyle}')) {
                Log::info('Updating search prompt to include {nameStyle} placeholder');
                $searchPrompt = $nameGenerator->getDefaultSearchPrompt();
                AppSetting::setValue('name_generator_search_prompt', $searchPrompt);
            } else {
                Log::debug('Loaded search prompt from database', ['length' => strlen($searchPrompt)]);
            }
        }

        return view('settings.names.generate', compact(
            'countries',
            'countsByCountry',
            'isApiConfigured',
            'enabledModels',
            'generatePrompt',
            'searchPrompt'
        ));
    }

    /**
     * Generate names using AI (returns JSON for review).
     */
    public function generateNames(Request $request, NameGeneratorService $nameGenerator)
    {
        // Increase execution time for AI generation (can take 60-120 seconds)
        set_time_limit(180); // 3 minutes
        
        $validated = $request->validate([
            'country_code' => 'required|string|size:2|exists:countries,code',
            'gender' => 'required|in:male,female,unisex',
            'count' => ['required', function ($attribute, $value, $fail) {
                if ($value === 'auto') {
                    return; // 'auto' is valid
                }
                if (!is_numeric($value) || $value < 5 || $value > 100) {
                    $fail('The count must be between 5 and 100, or "auto".');
                }
            }],
            'model' => 'nullable|string|max:100',
            'use_search' => 'nullable|boolean',
            'given_name_style' => 'nullable|in:mixed,mostly_single,mostly_two,all_single,all_two',
            'family_name_style' => 'nullable|in:mixed,mostly_single,mostly_two,all_single,all_two',
        ]);

        try {
            // Generate names but don't save them yet
            // If count is 'auto', pass null to let the service handle it
            $count = $validated['count'] === 'auto' ? 'auto' : (int) $validated['count'];
            
            $names = $nameGenerator->generateForReview(
                $validated['country_code'],
                $validated['gender'],
                $count,
                $validated['model'] ?? null,
                (bool) ($validated['use_search'] ?? false),
                $validated['given_name_style'] ?? 'mixed',
                $validated['family_name_style'] ?? 'mixed'
            );

            $countryName = Country::where('code', $validated['country_code'])->value('name');

            return response()->json([
                'success' => true,
                'names' => $names,
                'country_code' => $validated['country_code'],
                'country_name' => $countryName,
                'gender' => $validated['gender'],
            ]);

        } catch (\Exception $e) {
            Log::error('Name generation failed', [
                'error' => $e->getMessage(),
                'country_code' => $request->country_code,
                'gender' => $request->gender,
                'use_search' => $request->use_search,
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update name generator prompts.
     */
    public function updateNamePrompts(Request $request)
    {
        $validated = $request->validate([
            'generate_prompt' => 'required|string|min:50',
            'search_prompt' => 'required|string|min:50',
        ]);

        try {
            Log::info('Updating custom prompts in DATABASE', [
                'generate_prompt_length' => strlen($validated['generate_prompt']),
                'search_prompt_length' => strlen($validated['search_prompt']),
            ]);
            
            AppSetting::setValue('name_generator_prompt', $validated['generate_prompt']);
            AppSetting::setValue('name_generator_search_prompt', $validated['search_prompt']);

            return response()->json([
                'success' => true,
                'message' => 'Prompts updated successfully in database',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update prompts in database', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'Failed to update prompts: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reset name generator prompts to defaults.
     */
    public function resetNamePrompts(NameGeneratorService $nameGenerator)
    {
        try {
            Log::info('Resetting prompts to defaults in DATABASE');
            
            $generatePrompt = $nameGenerator->getDefaultGeneratePrompt();
            $searchPrompt = $nameGenerator->getDefaultSearchPrompt();

            AppSetting::setValue('name_generator_prompt', $generatePrompt);
            AppSetting::setValue('name_generator_search_prompt', $searchPrompt);

            Log::info('Prompts reset successfully in DATABASE', [
                'generate_prompt_length' => strlen($generatePrompt),
                'search_prompt_length' => strlen($searchPrompt),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prompts reset to defaults in database',
                'generate_prompt' => $generatePrompt,
                'search_prompt' => $searchPrompt,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to reset prompts in database', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'Failed to reset prompts: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check for duplicates in generated names.
     */
    public function checkDuplicates(Request $request)
    {
        $validated = $request->validate([
            'names' => 'required|array',
            'names.*.given_name' => 'required|string|max:100',
            'names.*.family_name' => 'required|string|max:100',
            'country_code' => 'required|string|size:2|exists:countries,code',
            'gender' => 'required|in:male,female,unisex',
        ]);

        $duplicateIndices = [];

        foreach ($validated['names'] as $index => $nameData) {
            $exists = PersonName::where('given_name', $nameData['given_name'])
                ->where('family_name', $nameData['family_name'])
                ->where('country_code', $validated['country_code'])
                ->where('gender', $validated['gender'])
                ->exists();

            if ($exists) {
                $duplicateIndices[] = $index;
            }
        }

        return response()->json([
            'success' => true,
            'duplicates' => $duplicateIndices,
        ]);
    }

    /**
     * Save selected names from the review.
     */
    public function saveSelectedNames(Request $request)
    {
        $validated = $request->validate([
            'names' => 'required|array|min:1',
            'names.*.given_name' => 'required|string|max:100',
            'names.*.family_name' => 'required|string|max:100',
            'names.*.country_code' => 'required|string|size:2|exists:countries,code',
            'names.*.gender' => 'required|in:male,female,unisex',
        ]);

        $created = 0;
        $duplicates = 0;

        foreach ($validated['names'] as $nameData) {
            // Check for duplicates
            $exists = PersonName::where('given_name', $nameData['given_name'])
                ->where('family_name', $nameData['family_name'])
                ->where('country_code', $nameData['country_code'])
                ->where('gender', $nameData['gender'])
                ->exists();

            if ($exists) {
                $duplicates++;
                continue;
            }

            PersonName::create([
                'given_name' => $nameData['given_name'],
                'family_name' => $nameData['family_name'],
                'country_code' => $nameData['country_code'],
                'gender' => $nameData['gender'],
                'source' => 'ai_generated',
                'is_active' => true,
            ]);
            $created++;
        }

        return response()->json([
            'success' => true,
            'created' => $created,
            'duplicates' => $duplicates,
        ]);
    }

    /**
     * Show CSV import form.
     */
    public function showImportNames()
    {
        $countries = Country::active()->ordered()->get();
        return view('settings.names.import', compact('countries'));
    }

    /**
     * Import names from CSV.
     */
    public function importNames(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120', // 5MB max
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $created = 0;
        $duplicates = 0;
        $errors = 0;
        $lineNumber = 0;
        $errorMessages = [];

        if (($handle = fopen($path, 'r')) !== false) {
            // Skip header row
            $header = fgetcsv($handle);
            
            // Validate header
            $expectedHeader = ['given_name', 'family_name', 'country_code', 'gender'];
            $headerLower = array_map('strtolower', array_map('trim', $header));
            
            if ($headerLower !== $expectedHeader) {
                return back()->with('error', 'Invalid CSV format. Expected columns: given_name, family_name, country_code, gender');
            }

            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;
                
                if (count($row) < 4) {
                    $errors++;
                    $errorMessages[] = "Line {$lineNumber}: Invalid row format";
                    continue;
                }

                $givenName = trim($row[0]);
                $familyName = trim($row[1]);
                $countryCode = strtoupper(trim($row[2]));
                $gender = strtolower(trim($row[3]));

                // Validate data
                if (empty($givenName) || empty($familyName)) {
                    $errors++;
                    $errorMessages[] = "Line {$lineNumber}: Empty name";
                    continue;
                }

                if (!in_array($gender, ['male', 'female', 'unisex'])) {
                    $errors++;
                    $errorMessages[] = "Line {$lineNumber}: Invalid gender '{$gender}'";
                    continue;
                }

                if (!Country::where('code', $countryCode)->exists()) {
                    $errors++;
                    $errorMessages[] = "Line {$lineNumber}: Unknown country code '{$countryCode}'";
                    continue;
                }

                // Check for duplicates
                $exists = PersonName::where('given_name', $givenName)
                    ->where('family_name', $familyName)
                    ->where('country_code', $countryCode)
                    ->where('gender', $gender)
                    ->exists();

                if ($exists) {
                    $duplicates++;
                    continue;
                }

                try {
                    PersonName::create([
                        'given_name' => $givenName,
                        'family_name' => $familyName,
                        'country_code' => $countryCode,
                        'gender' => $gender,
                        'source' => 'csv_import',
                        'is_active' => true,
                    ]);
                    $created++;
                } catch (\Exception $e) {
                    $errors++;
                    $errorMessages[] = "Line {$lineNumber}: " . $e->getMessage();
                }
            }

            fclose($handle);
        }

        $message = "Import completed: {$created} names created, {$duplicates} duplicates skipped, {$errors} errors.";
        
        if (!empty($errorMessages) && count($errorMessages) <= 5) {
            $message .= ' Errors: ' . implode('; ', $errorMessages);
        }

        return redirect()
            ->route('settings.names.index')
            ->with($created > 0 ? 'success' : 'warning', $message);
    }

    /**
     * Download CSV template for name import.
     */
    public function exportNamesTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="names_import_template.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['given_name', 'family_name', 'country_code', 'gender']);
            
            // Example rows - showing various cultural naming conventions
            
            // USA - Simple names
            fputcsv($file, ['John', 'Smith', 'US', 'male']);
            fputcsv($file, ['Emily', 'Johnson', 'US', 'female']);
            
            // UK
            fputcsv($file, ['James', 'Wilson', 'GB', 'male']);
            fputcsv($file, ['Charlotte', 'Thompson', 'GB', 'female']);
            
            // Spain - Compound given names + Two surnames
            fputcsv($file, ['Juan Carlos', 'García López', 'ES', 'male']);
            fputcsv($file, ['María José', 'Rodríguez Fernández', 'ES', 'female']);
            
            // Brazil - Compound names + Multiple surnames
            fputcsv($file, ['João Pedro', 'da Silva Santos', 'BR', 'male']);
            fputcsv($file, ['Ana Carolina', 'de Oliveira Costa', 'BR', 'female']);
            
            // UAE - Arabic names with patronymics
            fputcsv($file, ['Mohammed', 'Al-Rashid', 'AE', 'male']);
            fputcsv($file, ['Fatima', 'Al-Maktoum', 'AE', 'female']);
            
            // France - Compound first names
            fputcsv($file, ['Jean-Pierre', 'Dubois', 'FR', 'male']);
            fputcsv($file, ['Marie-Claire', 'Laurent', 'FR', 'female']);
            
            // Netherlands - Compound surnames
            fputcsv($file, ['Pieter', 'van der Berg', 'NL', 'male']);
            fputcsv($file, ['Sophie', 'de Vries', 'NL', 'female']);
            
            // Germany
            fputcsv($file, ['Klaus', 'Müller', 'DE', 'male']);
            fputcsv($file, ['Anna', 'Schmidt', 'DE', 'female']);
            
            // Japan
            fputcsv($file, ['Hiroshi', 'Tanaka', 'JP', 'male']);
            fputcsv($file, ['Yuki', 'Suzuki', 'JP', 'female']);
            
            // China
            fputcsv($file, ['Wei', 'Zhang', 'CN', 'male']);
            fputcsv($file, ['Mei Lin', 'Wang', 'CN', 'female']);
            
            // India
            fputcsv($file, ['Ravi Kumar', 'Sharma', 'IN', 'male']);
            fputcsv($file, ['Priya', 'Patel', 'IN', 'female']);
            
            // Korea
            fputcsv($file, ['Min-jun', 'Park', 'KR', 'male']);
            fputcsv($file, ['Soo-yeon', 'Kim', 'KR', 'female']);
            
            // Unisex example
            fputcsv($file, ['Alex', 'Taylor', 'GB', 'unisex']);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API: Get name count for a country (used by AJAX).
     */
    public function getNameCountForCountry(Request $request)
    {
        $countryCode = $request->input('country_code');
        
        if (!$countryCode) {
            return response()->json(['count' => 0, 'by_gender' => []]);
        }

        $total = PersonName::active()->byCountry($countryCode)->count();
        $byGender = PersonName::getCountByCountryAndGender($countryCode);

        return response()->json([
            'count' => $total,
            'by_gender' => $byGender,
        ]);
    }

    /**
     * Show version history page
     */
    public function showVersion()
    {
        return view('settings.version');
    }

    /**
     * Show prototypes page.
     */
    public function prototypes()
    {
        $prototypes = [
            [
                'title' => 'QS Global Employer Survey',
                'description' => 'Complete employer survey covering demographics, hiring decisions, university nominations, skills assessment, and contact preferences.',
                'pages' => 23,
                'url' => asset('prototypes/surveys/employer-survey-page1.html'),
                'status' => 'completed',
                'last_updated' => 'December 25, 2025',
            ],
            [
                'title' => 'QS Global Academic Survey',
                'description' => 'Complete academic survey covering personal details, knowledge specification, subject expertise, university nominations, and social engagement.',
                'pages' => 13,
                'url' => asset('prototypes/surveys/academic-survey-page1.html'),
                'status' => 'completed',
                'last_updated' => 'December 25, 2025',
            ],
        ];

        return view('settings.prototypes', compact('prototypes'));
    }

    // =========================================================================
    // SYSTEM SETTINGS (TIMEZONE, ETC)
    // =========================================================================

    /**
     * Show system settings page.
     */
    public function systemSettings()
    {
        $appTimezone = AppSetting::getValue('app_timezone', 'UTC');
        $currentTime = now()->timezone($appTimezone)->format('Y-m-d H:i:s');
        
        // Get common timezones grouped by region
        $timezones = $this->getGroupedTimezones();
        
        return view('settings.system-settings', compact('appTimezone', 'currentTime', 'timezones'));
    }

    /**
     * Save system settings.
     */
    public function saveSystemSettings(Request $request)
    {
        $validated = $request->validate([
            'app_timezone' => 'required|string|max:100',
        ]);

        // Validate timezone
        if (!in_array($validated['app_timezone'], timezone_identifiers_list())) {
            return back()->with('error', 'Invalid timezone selected.');
        }

        AppSetting::setValue('app_timezone', $validated['app_timezone'], [
            'type' => 'string',
            'group' => 'system',
            'label' => 'Application Timezone',
            'description' => 'Default timezone used throughout the application',
        ]);

        // Set timezone immediately for current request
        date_default_timezone_set($validated['app_timezone']);
        config(['app.timezone' => $validated['app_timezone']]);

        return redirect()
            ->route('settings.system')
            ->with('success', 'System settings saved successfully. Timezone is now active.');
    }

    /**
     * Show system updates (Git commit log) page.
     */
    public function systemUpdates()
    {
        $branch = null;
        $commits = [];
        $error = null;

        try {
            // Check if .git directory exists
            if (!is_dir(base_path('.git'))) {
                $error = 'This application is not in a Git repository.';
                return view('settings.system-updates', compact('branch', 'commits', 'error'));
            }

            // Determine Git executable path
            $gitPath = 'git'; // Default for Linux/Mac or if git is in PATH
            
            // On Windows, try common Git installation paths
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                $commonPaths = [
                    'C:\Program Files\Git\bin\git.exe',
                    'C:\Program Files (x86)\Git\bin\git.exe',
                    'git', // Fallback to PATH
                ];
                
                foreach ($commonPaths as $path) {
                    if ($path === 'git' || file_exists($path)) {
                        $gitPath = $path;
                        break;
                    }
                }
            }

            // Fetch current branch name
            $branchCommand = '"' . $gitPath . '" rev-parse --abbrev-ref HEAD';
            $branchResult = Process::path(base_path())->run($branchCommand);
            
            if ($branchResult->successful()) {
                $branch = trim($branchResult->output());
            }

            // Fetch last 50 commits with subject and body
            // Using a custom separator to handle multi-line commit messages
            $separator = '|||COMMIT_END|||';
            $commitsCommand = '"' . $gitPath . '" log --pretty=format:"%h|%an|%ad|%s|%b' . $separator . '" --date=iso -50';
            $commitsResult = Process::path(base_path())->run($commitsCommand);
            
            if ($commitsResult->successful()) {
                $output = trim($commitsResult->output());
                if (!empty($output)) {
                    $commitBlocks = explode($separator, $output);
                    foreach ($commitBlocks as $block) {
                        $block = trim($block);
                        if (empty($block)) {
                            continue;
                        }
                        
                        $parts = explode('|', $block, 5);
                        if (count($parts) >= 4) {
                            $commitDate = $parts[2]; // ISO format: 2025-12-29 14:30:45 +0100
                            // Extract just the date and time part
                            $dateParts = explode(' ', $commitDate);
                            $dateOnly = $dateParts[0] ?? $commitDate;
                            $timeOnly = $dateParts[1] ?? '';
                            
                            // Get commit body if it exists
                            $body = isset($parts[4]) ? trim($parts[4]) : '';
                            
                            $commits[] = [
                                'hash' => $parts[0],
                                'author' => $parts[1],
                                'date' => $dateOnly . ' ' . $timeOnly,
                                'timestamp' => strtotime($commitDate),
                                'message' => $parts[3],
                                'body' => $body,
                            ];
                        }
                    }
                }
            } else {
                // Log the actual error for debugging
                $errorOutput = $commitsResult->errorOutput();
                Log::error('System Updates - Git command failed: ' . $errorOutput);
                $error = 'Unable to fetch Git commits. Please ensure Git is installed and accessible. Error: ' . $errorOutput;
            }
        } catch (\Exception $e) {
            Log::error('System Updates - Git error: ' . $e->getMessage());
            $error = 'An error occurred while fetching system updates: ' . $e->getMessage();
        }

        return view('settings.system-updates', compact('branch', 'commits', 'error'));
    }

    /**
     * Get grouped timezones for better UX.
     */
    private function getGroupedTimezones()
    {
        $commonTimezones = [
            'Popular' => [
                'UTC' => 'UTC (Coordinated Universal Time)',
                'America/New_York' => 'Eastern Time (US & Canada)',
                'America/Chicago' => 'Central Time (US & Canada)',
                'America/Denver' => 'Mountain Time (US & Canada)',
                'America/Los_Angeles' => 'Pacific Time (US & Canada)',
                'Europe/London' => 'London (GMT/BST)',
                'Europe/Paris' => 'Paris, Berlin, Rome',
                'Europe/Moscow' => 'Moscow',
                'Asia/Dubai' => 'Dubai, Abu Dhabi',
                'Asia/Singapore' => 'Singapore, Kuala Lumpur',
                'Asia/Hong_Kong' => 'Hong Kong',
                'Asia/Shanghai' => 'Beijing, Shanghai',
                'Asia/Tokyo' => 'Tokyo, Osaka',
                'Australia/Sydney' => 'Sydney, Melbourne',
                'Pacific/Auckland' => 'Auckland, Wellington',
            ],
            'Asia' => [
                'Asia/Kabul' => 'Kabul',
                'Asia/Dubai' => 'Dubai, Muscat',
                'Asia/Karachi' => 'Karachi, Islamabad',
                'Asia/Kolkata' => 'Mumbai, Kolkata, New Delhi',
                'Asia/Dhaka' => 'Dhaka',
                'Asia/Bangkok' => 'Bangkok, Hanoi, Jakarta',
                'Asia/Singapore' => 'Singapore',
                'Asia/Kuala_Lumpur' => 'Kuala Lumpur',
                'Asia/Hong_Kong' => 'Hong Kong',
                'Asia/Shanghai' => 'Beijing, Shanghai',
                'Asia/Taipei' => 'Taipei',
                'Asia/Seoul' => 'Seoul',
                'Asia/Tokyo' => 'Tokyo, Osaka, Sapporo',
            ],
            'Europe' => [
                'Europe/London' => 'London, Dublin, Edinburgh',
                'Europe/Paris' => 'Paris, Brussels, Amsterdam',
                'Europe/Berlin' => 'Berlin, Vienna, Rome',
                'Europe/Athens' => 'Athens, Bucharest, Istanbul',
                'Europe/Moscow' => 'Moscow, St. Petersburg',
            ],
            'Americas' => [
                'America/New_York' => 'Eastern Time',
                'America/Chicago' => 'Central Time',
                'America/Denver' => 'Mountain Time',
                'America/Phoenix' => 'Arizona (no DST)',
                'America/Los_Angeles' => 'Pacific Time',
                'America/Anchorage' => 'Alaska',
                'America/Sao_Paulo' => 'São Paulo, Buenos Aires',
                'America/Mexico_City' => 'Mexico City',
            ],
            'Australia & Pacific' => [
                'Australia/Perth' => 'Perth',
                'Australia/Adelaide' => 'Adelaide',
                'Australia/Sydney' => 'Sydney, Melbourne, Canberra',
                'Australia/Brisbane' => 'Brisbane',
                'Pacific/Auckland' => 'Auckland, Wellington',
                'Pacific/Fiji' => 'Fiji',
            ],
        ];

        return $commonTimezones;
    }
}
