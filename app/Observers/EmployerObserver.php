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
        // If country was changed during save, update all contacts
        if ($employer->wasChanged('country')) {
            $employer->contacts()->update([
                'country' => $employer->country
            ]);
        }
    }
}
