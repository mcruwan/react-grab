<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates a separate table for tracking multiple survey URLs per participation.
     * This allows tracking all links sent to a participant (e.g., when links are broken
     * and QS sends replacement links).
     */
    public function up(): void
    {
        Schema::create('participation_survey_urls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_survey_participation_id')
                  ->constrained('qs_survey_participations')
                  ->onDelete('cascade');
            
            // The survey URL
            $table->string('url', 2048);
            
            // Tracking fields
            $table->date('received_at')->nullable();
            $table->enum('status', ['active', 'broken', 'expired', 'used'])->default('active');
            $table->text('notes')->nullable();
            
            // Order/priority (latest link is usually the valid one)
            $table->unsignedSmallInteger('sequence')->default(1);
            
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index('received_at');
        });

        // Migrate existing URLs from qs_survey_participations to the new table
        $participations = \DB::table('qs_survey_participations')
            ->whereNotNull('unique_survey_url')
            ->get();

        foreach ($participations as $participation) {
            \DB::table('participation_survey_urls')->insert([
                'qs_survey_participation_id' => $participation->id,
                'url' => $participation->unique_survey_url,
                'received_at' => $participation->url_received_at,
                'status' => 'active',
                'notes' => $participation->notes,
                'sequence' => 1,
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
        Schema::dropIfExists('participation_survey_urls');
    }
};












































