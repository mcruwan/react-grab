<?php

namespace App\Observers;

use App\Models\University;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UniversityObserver
{
    /**
     * Handle the University "created" event.
     */
    public function created(University $university): void
    {
        $this->logActivity($university, 'created', null, $university->getAttributes());
        $this->clearCache();
    }

    /**
     * Handle the University "updated" event.
     */
    public function updated(University $university): void
    {
        $this->logActivity($university, 'updated', $university->getOriginal(), $university->getChanges());
        $this->clearCache();
    }

    /**
     * Handle the University "deleted" event.
     */
    public function deleted(University $university): void
    {
        $this->logActivity($university, 'deleted', $university->getAttributes(), null);
        $this->clearCache();
    }

    /**
     * Handle the University "restored" event.
     */
    public function restored(University $university): void
    {
        $this->logActivity($university, 'restored', null, $university->getAttributes());
        $this->clearCache();
    }

    /**
     * Log activity to activity_logs table.
     */
    protected function logActivity(University $university, string $action, ?array $oldValues, ?array $newValues): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => get_class($university),
            'subject_id' => $university->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Clear all relevant caches when university data changes.
     */
    protected function clearCache(): void
    {
        // Clear university countries cache
        Cache::forget('university_countries');
        
        // Dashboard cache will expire naturally (15 min TTL)
        // In production with Redis, consider using cache tags for better invalidation
    }
}
