<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->enum('status', ['upcoming', 'running', 'completed'])->default('upcoming');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->unsignedInteger('theory_marks')->default(0);
            $table->unsignedInteger('practical_marks')->default(0);
            $table->unsignedInteger('obtained_marks')->default(0);
            $table->string('grade', 10)->nullable();
            $table->string('remarks', 255)->nullable();
            $table->unsignedBigInteger('entered_by')->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'student_id', 'subject_id'], 'uniq_mark');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
        Schema::dropIfExists('exams');
    }
};
