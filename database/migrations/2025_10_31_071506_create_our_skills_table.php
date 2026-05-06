<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('our_skills', function (Blueprint $table) {
            $table->id();

            // Section Title
            $table->string('section_title')->nullable();

            // Skill 1
            $table->string('skill_1_name')->nullable();
            $table->integer('skill_1_percentage')->nullable();

            // Skill 2
            $table->string('skill_2_name')->nullable();
            $table->integer('skill_2_percentage')->nullable();

            // Skill 3
            $table->string('skill_3_name')->nullable();
            $table->integer('skill_3_percentage')->nullable();

            // Team Description
            $table->text('team_description')->nullable();

            // Gallery Images
            $table->string('image_1')->nullable();
            $table->string('image_2')->nullable();
            $table->string('image_3')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('our_skills');
    }
};
