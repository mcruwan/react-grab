<?php

namespace App\Observers;

use App\Models\Employer;

class EmployerObserver
{
    /**
     * Handle the Employer "updated" event.
     * Sync country to all contacts when employer's country changes.
     */
    public function updated(Employer $employer): void
    {
        // If country changed, update all contacts
        if ($employer->isDirty('country')) {
            $employer->contacts()->update([
                'country' => $employer->country
            ]);
        }
    }
}
