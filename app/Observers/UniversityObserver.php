<?php

namespace App\Observers;

use App\Models\University;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class UniversityObserver
{
    /**
     * Handle the University "created" event.
     */
    public function created(University $university): void
    {
        $this->logActivity($university, 'created', null, $university->getAttributes());
    }

    /**
     * Handle the University "updated" event.
     */
    public function updated(University $university): void
    {
        $this->logActivity($university, 'updated', $university->getOriginal(), $university->getChanges());
    }

    /**
     * Handle the University "deleted" event.
     */
    public function deleted(University $university): void
    {
        $this->logActivity($university, 'deleted', $university->getAttributes(), null);
    }

    /**
     * Handle the University "restored" event.
     */
    public function restored(University $university): void
    {
        $this->logActivity($university, 'restored', null, $university->getAttributes());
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
}
