<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('profiles')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('st_academic_years')->onDelete('cascade');
            $table->foreignId('cycle_id')->constrained('st_cycles')->onDelete('cascade');
            $table->string('enrollmentStatus')->nullable();
            $table->foreignId('class_id')->nullable()->constrained('st_classrooms')->onDelete('set null');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_academic_years');
    }
};
