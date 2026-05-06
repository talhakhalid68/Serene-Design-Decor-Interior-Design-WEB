<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('our_skills', function (Blueprint $table) {
            $table->text('description')->nullable()->after('section_title');
        });
    }

    public function down(): void
    {
        Schema::table('our_skills', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
