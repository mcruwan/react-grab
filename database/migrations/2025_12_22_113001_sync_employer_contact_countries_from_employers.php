<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Sync country from employers to their contacts.
     */
    public function up(): void
    {
        // Update all employer contacts to inherit country from their employer
        DB::statement("
            UPDATE employer_contacts ec
            INNER JOIN employers e ON ec.employer_id = e.id
            SET ec.country = e.country
            WHERE e.country IS NOT NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to reverse - country data is still valid
    }
};
