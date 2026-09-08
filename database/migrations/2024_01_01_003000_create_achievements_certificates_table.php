<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('type', 50)->default('other'); // academic, sports, cultural, other
            $table->text('description')->nullable();
            $table->date('date')->nullable();
            $table->string('issued_by', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('type', 50)->default('other'); // academic, completion, participation, other
            $table->text('description')->nullable();
            $table->date('issued_date')->nullable();
            $table->string('issued_by', 100)->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('achievements');
    }
};
