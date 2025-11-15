<?php

namespace App\Observers;

use App\Models\Academic;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class AcademicObserver
{
    /**
     * Handle the Academic "created" event.
     */
    public function created(Academic $academic): void
    {
        $this->logActivity($academic, 'created', null, $academic->getAttributes());
    }

    /**
     * Handle the Academic "updated" event.
     */
    public function updated(Academic $academic): void
    {
        $this->logActivity($academic, 'updated', $academic->getOriginal(), $academic->getChanges());
    }

    /**
     * Handle the Academic "deleted" event.
     */
    public function deleted(Academic $academic): void
    {
        $this->logActivity($academic, 'deleted', $academic->getAttributes(), null);
    }

    /**
     * Handle the Academic "restored" event.
     */
    public function restored(Academic $academic): void
    {
        $this->logActivity($academic, 'restored', null, $academic->getAttributes());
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
}
