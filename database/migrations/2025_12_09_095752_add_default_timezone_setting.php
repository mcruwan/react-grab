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
        // Insert default timezone setting if it doesn't exist
        $exists = DB::table('app_settings')->where('key', 'app_timezone')->exists();
        
        if (!$exists) {
            DB::table('app_settings')->insert([
                'key' => 'app_timezone',
                'value' => 'Asia/Singapore',
                'type' => 'string',
                'group' => 'system',
                'label' => 'Application Timezone',
                'description' => 'Default timezone used throughout the application',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the timezone setting
        DB::table('app_settings')->where('key', 'app_timezone')->delete();
    }
};
