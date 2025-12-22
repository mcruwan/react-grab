<?php

namespace App\Observers;

use App\Models\EmployerContact;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class EmployerContactObserver
{
    /**
     * Handle the EmployerContact "creating" event.
     * Auto-populate country from employer before saving.
     */
    public function creating(EmployerContact $contact): void
    {
        $this->syncCountryFromEmployer($contact);
    }

    /**
     * Handle the EmployerContact "updating" event.
     * Auto-populate country from employer if employer changed.
     */
    public function updating(EmployerContact $contact): void
    {
        // If employer_id changed, sync the country
        if ($contact->isDirty('employer_id')) {
            $this->syncCountryFromEmployer($contact);
        }
    }

    /**
     * Handle the EmployerContact "created" event.
     */
    public function created(EmployerContact $contact): void
    {
        $this->logActivity($contact, 'created', null, $contact->getAttributes());
        $this->clearCache();
    }

    /**
     * Handle the EmployerContact "updated" event.
     */
    public function updated(EmployerContact $contact): void
    {
        $this->logActivity($contact, 'updated', $contact->getOriginal(), $contact->getChanges());
        $this->clearCache();
    }

    /**
     * Handle the EmployerContact "deleted" event.
     */
    public function deleted(EmployerContact $contact): void
    {
        $this->logActivity($contact, 'deleted', $contact->getAttributes(), null);
        $this->clearCache();
    }

    /**
     * Handle the EmployerContact "restored" event.
     */
    public function restored(EmployerContact $contact): void
    {
        $this->logActivity($contact, 'restored', null, $contact->getAttributes());
        $this->clearCache();
    }

    /**
     * Log activity to activity_logs table.
     */
    protected function logActivity(EmployerContact $contact, string $action, ?array $oldValues, ?array $newValues): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => get_class($contact),
            'subject_id' => $contact->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Sync country from employer to contact.
     */
    protected function syncCountryFromEmployer(EmployerContact $contact): void
    {
        if ($contact->employer_id) {
            $employer = $contact->employer ?? \App\Models\Employer::find($contact->employer_id);
            if ($employer && $employer->country) {
                $contact->country = $employer->country;
            }
        }
    }

    /**
     * Clear all relevant caches when employer contact data changes.
     */
    protected function clearCache(): void
    {
        // Clear employer contact countries cache
        Cache::forget('employer_contact_countries');
    }
}
