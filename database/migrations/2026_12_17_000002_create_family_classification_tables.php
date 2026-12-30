<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarkebas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('tribes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->timestamps();
        });

        Schema::create('big_families', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('tarkeba_id')->nullable()->constrained('tarkebas')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('family_shows', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('name_js')->nullable();
            $table->foreignId('big_family_id')->nullable()->constrained('big_families')->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('nation', 50)->nullable();
            $table->string('who')->nullable();
            $table->timestamps();
        });

        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('family_show_id')->nullable()->constrained('family_shows')->nullOnDelete();
            $table->foreignId('big_family_id')->nullable()->constrained('big_families')->nullOnDelete();
            $table->foreignId('tribe_id')->nullable()->constrained('tribes')->nullOnDelete();
            $table->foreignId('country_id')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('nation', 50)->nullable();
            $table->text('who')->nullable();
            $table->boolean('ok')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('families');
        Schema::dropIfExists('family_shows');
        Schema::dropIfExists('big_families');
        Schema::dropIfExists('tribes');
        Schema::dropIfExists('tarkebas');
    }
};
