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
        Schema::create('ai_prompts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('ai_prompt_categories')->onDelete('cascade');
            $table->string('key')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('default_model_id')->nullable();
            $table->string('usage_location')->nullable();
            $table->text('system_message');
            $table->text('user_prompt');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_prompts');
    }
};
