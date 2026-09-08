<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->index('status');
            $table->index(['class_id', 'section_id']);
            $table->index('academic_year_id');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['student_id', 'date']);
            $table->index('date');
            $table->index('status');
        });

        Schema::table('marks', function (Blueprint $table) {
            $table->index(['exam_id', 'subject_id']);
            $table->index('student_id');
        });

        Schema::table('fee_assignments', function (Blueprint $table) {
            $table->index('status');
            $table->index('student_id');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->index(['date', 'category']);
        });

        Schema::table('salaries', function (Blueprint $table) {
            $table->index('month');
            $table->index('status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('action');
            $table->index('user_id');
        });

        Schema::table('routines', function (Blueprint $table) {
            $table->index(['academic_year_id', 'class_id', 'section_id']);
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['class_id', 'section_id']);
            $table->dropIndex('academic_year_id');
        });
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['student_id', 'date']);
            $table->dropIndex('date');
            $table->dropIndex('status');
        });
        Schema::table('marks', function (Blueprint $table) {
            $table->dropIndex(['exam_id', 'subject_id']);
            $table->dropIndex('student_id');
        });
        Schema::table('fee_assignments', function (Blueprint $table) {
            $table->dropIndex('status');
            $table->dropIndex('student_id');
        });
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('action');
            $table->dropIndex('user_id');
        });
    }
};
