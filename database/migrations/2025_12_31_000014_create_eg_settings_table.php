<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eg_settings', function (Blueprint $table) {
            $table->id();
            $table->json('landing_title')->nullable();
            $table->json('vision_title')->nullable();
            $table->json('vision_texts')->nullable();
            $table->string('advantages_title', 255)->nullable();
            $table->string('tips_title', 255)->nullable();
            $table->json('socials')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eg_settings');
    }
};
