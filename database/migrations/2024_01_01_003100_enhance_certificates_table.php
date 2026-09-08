<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->string('certificate_number', 50)->unique()->after('id')->nullable();
            $table->string('entity_type', 50)->after('student_id')->nullable(); // student, teacher, staff
            $table->unsignedBigInteger('entity_id')->after('entity_type')->nullable();
            $table->string('issued_to_name', 255)->after('entity_id')->nullable();
            $table->text('reason')->after('description')->nullable();
            $table->string('certificate_type', 50)->after('type')->default('character'); // character, transfer, bonafide, achievement, study, merit
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn(['certificate_number', 'entity_type', 'entity_id', 'issued_to_name', 'reason', 'certificate_type']);
        });
    }
};
