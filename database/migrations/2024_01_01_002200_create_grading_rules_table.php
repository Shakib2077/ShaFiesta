<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->string('name', 100);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('grading_rule_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grading_rule_id')->constrained('grading_rules')->cascadeOnDelete();
            $table->decimal('min_pct', 5, 2);
            $table->decimal('max_pct', 5, 2);
            $table->string('grade_letter', 10);
            $table->decimal('grade_point', 3, 1);
            $table->string('description', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_rule_items');
        Schema::dropIfExists('grading_rules');
    }
};
