<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('st_practices', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->date('date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->text('practiceType')->nullable();
            $table->text('practiceStatus')->nullable();
            $table->text('practiceLocation')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('st_practices');
    }
};
