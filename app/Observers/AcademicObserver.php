<?php

namespace App\Observers;

use App\Models\Academic;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AcademicObserver
{
    /**
     * Handle the Academic "created" event.
     */
    public function created(Academic $academic): void
    {
        $this->logActivity($academic, 'created', null, $academic->getAttributes());
        $this->clearCache();
    }

    /**
     * Handle the Academic "updated" event.
     */
    public function updated(Academic $academic): void
    {
        $this->logActivity($academic, 'updated', $academic->getOriginal(), $academic->getChanges());
        $this->clearCache();
    }

    /**
     * Handle the Academic "deleted" event.
     */
    public function deleted(Academic $academic): void
    {
        $this->logActivity($academic, 'deleted', $academic->getAttributes(), null);
        $this->clearCache();
    }

    /**
     * Handle the Academic "restored" event.
     */
    public function restored(Academic $academic): void
    {
        $this->logActivity($academic, 'restored', null, $academic->getAttributes());
        $this->clearCache();
    }

    /**
     * Log activity to activity_logs table.
     */
    protected function logActivity(Academic $academic, string $action, ?array $oldValues, ?array $newValues): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => get_class($academic),
            'subject_id' => $academic->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Clear all relevant caches when academic data changes.
     */
    protected function clearCache(): void
    {
        // Clear academic countries cache
        Cache::forget('academic_countries');
        
        // Clear dashboard cache for all users (since stats change)
        // Note: We use a pattern to clear all user-specific dashboard caches
        // In a production environment with Redis, you could use tags: Cache::tags(['dashboard'])->flush();
        // For now, we'll clear on next access (cache expires in 15 min anyway)
    }
}
