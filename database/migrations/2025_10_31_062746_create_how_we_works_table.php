<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('how_we_work', function (Blueprint $table) {
            $table->id();
            $table->string('section_title');
            $table->text('section_description')->nullable();

            // Stage 1
            $table->string('stage_1_title')->nullable();
            $table->text('stage_1_description')->nullable();
            $table->string('stage_1_icon')->nullable();

            // Stage 2
            $table->string('stage_2_title')->nullable();
            $table->text('stage_2_description')->nullable();
            $table->string('stage_2_icon')->nullable();

            // Stage 3
            $table->string('stage_3_title')->nullable();
            $table->text('stage_3_description')->nullable();
            $table->string('stage_3_icon')->nullable();

            // Stage 4
            $table->string('stage_4_title')->nullable();
            $table->text('stage_4_description')->nullable();
            $table->string('stage_4_icon')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('how_we_work');
    }
};
