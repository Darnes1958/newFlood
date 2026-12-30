<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // occupations بدل jobs لتفادي التعارض مع جدول طابور Laravel
        Schema::create('occupations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->unsignedTinyInteger('job_type')->nullable(); // App\Enums\JobType
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('qualifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('qualy_type')->nullable(); // App\Enums\QualyType
            $table->timestamps();
        });

        Schema::create('talents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->unsignedTinyInteger('talent_type')->nullable(); // App\Enums\TalentType
            $table->string('pre_name', 50)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('talents');
        Schema::dropIfExists('qualifications');
        Schema::dropIfExists('occupations');
    }
};
