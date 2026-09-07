<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->string('bus_number', 30);
            $table->string('driver_name', 100);
            $table->string('driver_phone', 20)->nullable();
            $table->string('route', 150);
            $table->text('pickup_points')->nullable();
            $table->decimal('monthly_fee', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('bus_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained('buses')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['bus_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_assignments');
        Schema::dropIfExists('buses');
    }
};
