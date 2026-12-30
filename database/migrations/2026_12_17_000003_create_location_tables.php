<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->timestamps();
        });

        Schema::create('roads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            // App\Enums\EastWest — تصنيف جغرافي للسكن/المسار
            $table->unsignedTinyInteger('east_west')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('streets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->foreignId('road_id')->nullable()->constrained('roads')->nullOnDelete();
            $table->boolean('building')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('streets');
        Schema::dropIfExists('roads');
        Schema::dropIfExists('areas');
    }
};
