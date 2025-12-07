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
        Schema::create('survey_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('qs_survey_id')->constrained('qs_surveys')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('participant_id')->nullable()->constrained('academics')->onDelete('set null');
            $table->string('action', 100)->index();
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
            
            // Indexes for performance
            $table->index(['qs_survey_id', 'created_at']);
            $table->index(['qs_survey_id', 'action']);
            $table->index(['qs_survey_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('survey_activity_logs');
    }
};
