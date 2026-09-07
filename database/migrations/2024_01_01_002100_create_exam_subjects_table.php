<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->date('exam_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedInteger('full_marks')->default(100);
            $table->unsignedInteger('pass_marks')->default(33);
            $table->unsignedInteger('theory_marks')->default(0);
            $table->unsignedInteger('mcq_marks')->default(0);
            $table->unsignedInteger('practical_marks')->default(0);
            $table->timestamps();

            $table->unique(['exam_id', 'subject_id'], 'uniq_exam_subject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_subjects');
    }
};
