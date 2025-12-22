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
        Schema::create('ai_prompt_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_prompt_id')->constrained('ai_prompts')->onDelete('cascade');
            $table->integer('version_number');
            $table->string('default_model_id')->nullable();
            $table->text('system_message');
            $table->text('user_prompt');
            $table->json('variables')->nullable();
            $table->string('changed_by')->nullable();
            $table->text('change_notes')->nullable();
            $table->timestamp('created_at');
            
            $table->index(['ai_prompt_id', 'version_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_prompt_versions');
    }
};
