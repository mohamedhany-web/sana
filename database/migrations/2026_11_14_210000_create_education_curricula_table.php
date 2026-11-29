<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_curricula', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name_ar');
            $table->string('name_en')->nullable();
            $table->string('country_code', 8)->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (Schema::hasTable('student_learning_profiles')
            && ! Schema::hasColumn('student_learning_profiles', 'education_curriculum_id')) {
            Schema::table('student_learning_profiles', function (Blueprint $table) {
                $table->foreignId('education_curriculum_id')
                    ->nullable()
                    ->after('academic_year_id')
                    ->constrained('education_curricula')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('student_learning_profiles')
            && Schema::hasColumn('student_learning_profiles', 'education_curriculum_id')) {
            Schema::table('student_learning_profiles', function (Blueprint $table) {
                $table->dropConstrainedForeignId('education_curriculum_id');
            });
        }

        Schema::dropIfExists('education_curricula');
    }
};
