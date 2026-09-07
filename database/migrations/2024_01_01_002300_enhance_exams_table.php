<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->foreignId('section_id')->nullable()->after('class_id')->constrained('sections')->nullOnDelete();
            $table->string('exam_type', 50)->nullable()->after('name');
        });

        Schema::table('marks', function (Blueprint $table) {
            $table->unsignedInteger('mcq_marks')->default(0)->after('practical_marks');
            $table->unsignedInteger('cq_marks')->default(0)->after('mcq_marks');
        });
    }

    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            $table->dropColumn(['mcq_marks', 'cq_marks']);
        });
        Schema::table('exams', function (Blueprint $table) {
            $table->dropForeign(['section_id']);
            $table->dropColumn(['section_id', 'exam_type']);
        });
    }
};
