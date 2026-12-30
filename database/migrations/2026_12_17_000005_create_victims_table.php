<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('victims', function (Blueprint $table) {
            $table->id();

            // مرجع للسجل في قاعدة Flood القديمة (للترحيل)
            $table->unsignedBigInteger('legacy_id')->nullable()->unique();

            // الأسماء
            $table->string('name1');
            $table->string('name2');
            $table->string('name3')->nullable();
            $table->string('name4')->nullable();
            $table->string('other_name', 50)->nullable();
            $table->string('full_name');

            // ترجمة JSON: {"ar":"...","en":"..."}
            $table->json('name1_js')->nullable();
            $table->json('name2_js')->nullable();
            $table->json('name3_js')->nullable();
            $table->json('name4_js')->nullable();
            $table->json('other_name_js')->nullable();
            $table->json('full_name_js')->nullable();

            // التصنيف العائلي (بدون cascade حتى لا تُحذف الضحايا بالخطأ)
            $table->foreignId('family_id')->constrained('families');
            $table->foreignId('family_show_id')->constrained('family_shows');

            // الموقع
            $table->foreignId('street_id')->nullable()->constrained('streets')->nullOnDelete();

            // بيانات شخصية
            $table->string('gender', 10)->nullable(); // ذكر / أنثى
            $table->unsignedSmallInteger('birth_year')->nullable();

            // علاقات عائلية (مرجع ذاتي — بدون cascade بسبب قيود SQL Server)
            $table->foreignId('husband_id')->nullable()->constrained('victims');
            $table->foreignId('wife_id')->nullable()->constrained('victims');
            $table->foreignId('wife2_id')->nullable()->constrained('victims');
            $table->foreignId('father_id')->nullable()->constrained('victims');
            $table->foreignId('mother_id')->nullable()->constrained('victims');
            $table->foreignId('grandfather_id')->nullable()->constrained('victims');
            $table->foreignId('grandmother_id')->nullable()->constrained('victims');

            // أعلام الأدوار في الشجرة
            $table->boolean('is_father')->nullable()->default(false);
            $table->boolean('is_mother')->nullable()->default(false);
            $table->boolean('is_grandfather')->nullable()->default(false);
            $table->boolean('is_grandmother')->nullable()->default(false);
            $table->boolean('is_great_grandfather')->nullable()->default(false);

            // مهنة ومؤهل
            $table->foreignId('occupation_id')->nullable()->constrained('occupations')->nullOnDelete();
            $table->foreignId('qualification_id')->nullable()->constrained('qualifications')->nullOnDelete();

            // ملاحظات وترجمتها
            $table->text('notes')->nullable();
            $table->json('notes_js')->nullable();

            // حالات خاصة
            $table->boolean('is_guest')->default(false);      // زائر/ضيف — التفاصيل في notes
            $table->boolean('died_at_work')->default(false);  // توفي أثناء عمله
            $table->boolean('died_rescuing')->default(false); // توفي وهو ينقذ — التفاصيل في notes

            // صور
            $table->string('image')->nullable();
            $table->json('images')->nullable();

            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('details')->nullable();

            $table->timestamps();

            $table->index('full_name');
            $table->index('gender');
            $table->index('birth_year');
        });

        Schema::create('victim_talent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('victim_id')->constrained('victims')->cascadeOnDelete();
            $table->foreignId('talent_id')->constrained('talents')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['victim_id', 'talent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('victim_talent');
        Schema::dropIfExists('victims');
    }
};
