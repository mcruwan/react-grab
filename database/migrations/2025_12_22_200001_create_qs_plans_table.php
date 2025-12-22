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
        Schema::create('qs_plans', function (Blueprint $table) {
            $table->id();
            $table->integer('year');
            $table->enum('type', ['academic', 'employer']);
            $table->string('name');
            $table->enum('status', ['draft', 'active', 'completed'])->default('draft');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('copied_from_id')->nullable()->constrained('qs_plans')->nullOnDelete();
            $table->timestamps();

            // Indexes
            $table->index(['year', 'type']);
            $table->index('status');
            $table->unique(['year', 'type', 'name']); // Prevent duplicate plan names for same year/type
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qs_plans');
    }
};
