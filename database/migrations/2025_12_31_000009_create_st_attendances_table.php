<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('st_attendances', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('target_id')->constrained('profiles')->onDelete('cascade');
            $table->boolean('is_student')->default(true);
            $table->foreignId('course_id')->nullable()->constrained('st_courses')->onDelete('set null');
            $table->boolean('is_for_day')->default(true);
            $table->foreignId('practice_id')->nullable()->constrained('st_practices')->onDelete('set null');
            $table->string('time_slot')->nullable();
            $table->boolean('is_late')->default(false);
            $table->string('notes')->nullable();
            $table->string('reasons')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('st_attendances');
    }
};
