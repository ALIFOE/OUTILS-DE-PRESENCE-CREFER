<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->foreignId('cycle_id')->nullable()->constrained('st_cycles')->onDelete('set null');
            $table->foreignId('classroom_id')->nullable()->constrained('st_classrooms')->onDelete('set null');
            $table->string('email', 255)->nullable();
            $table->string('phone', 255)->nullable();
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('avatar')->nullable();
            $table->string('sex')->nullable();
            $table->string('dob')->nullable();
            $table->string('pob', 255)->nullable();
            $table->string('nationality', 255)->nullable();
            $table->text('subjects_taught', 255)->nullable();
            $table->string('prefecture', 255)->nullable();
            $table->string('last_degree', 255)->nullable();
            $table->string('degree_date', 255)->nullable();
            $table->enum('user_type', ['student', 'teacher', 'admin'])->default('student');
            $table->json('address')->nullable();
            $table->json('emergency')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
