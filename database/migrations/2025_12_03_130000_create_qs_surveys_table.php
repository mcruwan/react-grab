<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates the qs_surveys table for managing QS survey campaigns.
     * Supports both Academic and Employer surveys (future-proof).
     */
    public function up(): void
    {
        Schema::create('qs_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "QS Academic Survey 2025"
            $table->enum('type', ['academic', 'employer'])->default('academic'); // Survey type
            $table->year('year'); // Survey year
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Index for quick lookup by type and status
            $table->index(['type', 'status']);
            $table->index('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_surveys');
    }
};

