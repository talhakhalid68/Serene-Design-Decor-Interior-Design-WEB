<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_us', function (Blueprint $table) {
            $table->id();
            $table->string('left_image');
            $table->string('left_image_2')->nullable();
            $table->string('experience_stat');
            $table->string('feedback_stat');
            $table->string('main_title');
            $table->text('description');
            $table->string('advantage_1');
            $table->string('advantage_2');
            $table->string('contact_person');
            $table->string('phone');
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_us');
    }
};
