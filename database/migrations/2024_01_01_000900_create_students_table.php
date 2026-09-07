<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 30)->unique();
            $table->string('admission_number', 30)->unique();
            $table->string('name', 120);
            $table->string('photo')->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('blood_group', 10)->nullable();
            $table->string('religion', 30)->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact', 30)->nullable();
            $table->date('admission_date')->nullable();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->unsignedInteger('roll')->nullable();
            $table->string('previous_school', 200)->nullable();
            $table->enum('status', ['applied', 'admitted', 'active', 'promoted', 'transferred', 'graduated', 'inactive'])->default('applied');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['class_id', 'section_id', 'roll'], 'uniq_roll');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
