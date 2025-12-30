<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, handle existing duplicates in employer_contacts table
        // Find duplicate emails and keep only the oldest record, deactivate others
        DB::statement("
            UPDATE employer_contacts 
            SET email = NULL, status = 'inactive'
            WHERE id NOT IN (
                SELECT MIN(id) 
                FROM (SELECT id, email FROM employer_contacts WHERE email IS NOT NULL) as temp 
                GROUP BY email
            )
            AND email IN (
                SELECT email 
                FROM (SELECT email FROM employer_contacts WHERE email IS NOT NULL) as temp2 
                GROUP BY email 
                HAVING COUNT(*) > 1
            )
        ");

        // Handle duplicates in employer_contact_emails table
        // Delete duplicate email records, keeping the oldest one for each email
        DB::statement("
            DELETE FROM employer_contact_emails
            WHERE id NOT IN (
                SELECT MIN(id)
                FROM (SELECT id, email FROM employer_contact_emails) as temp
                GROUP BY email
            )
            AND email IN (
                SELECT email
                FROM (SELECT email FROM employer_contact_emails) as temp2
                GROUP BY email
                HAVING COUNT(*) > 1
            )
        ");

        // Now add unique constraints
        Schema::table('employer_contact_emails', function (Blueprint $table) {
            // Add unique constraint on email column
            $table->unique('email');
        });

        Schema::table('employer_contacts', function (Blueprint $table) {
            // Add unique constraint on email column (for non-null values)
            $table->unique('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employer_contact_emails', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });

        Schema::table('employer_contacts', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });
    }
};
