<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('regions')->onDelete('cascade');
            $table->string('slug', 50);
            $table->string('name', 100);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['parent_id', 'is_active', 'sort_order']);
            $table->unique(['parent_id', 'slug']); // Slug unique within parent
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
