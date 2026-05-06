<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('slug')->nullable()->unique();
        $table->unsignedBigInteger('category_id');
        $table->longText('description')->nullable();
        $table->string('image')->nullable();
        $table->string('meta_title')->nullable();
        $table->longText('meta_description')->nullable();
        $table->longText('meta_keywords')->nullable();
        $table->boolean('status')->default(1);
        $table->longText('content')->nullable();
        $table->timestamps();

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
