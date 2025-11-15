<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('academic_emails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_id')->constrained('academics')->onDelete('cascade')->index();
            $table->string('email')->unique()->index();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            
            // Composite Indexes for performance
            $table->index(['academic_id', 'status']);
            $table->index(['email', 'status']);
        });
        
        // Add fulltext index for fast email search (MySQL specific)
        DB::statement('ALTER TABLE academic_emails ADD FULLTEXT fulltext_email (email)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_emails');
    }
};
