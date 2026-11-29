<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('portfolio_projects')) {
            return;
        }

        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // جداول academic_years / advanced_courses تُنشأ لاحقاً — نؤجّل قيود FK إن لم تكن موجودة
            if (Schema::hasTable('academic_years')) {
                $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            } else {
                $table->unsignedBigInteger('academic_year_id')->nullable();
            }
            if (Schema::hasTable('advanced_courses')) {
                $table->foreignId('advanced_course_id')->nullable()->constrained('advanced_courses')->nullOnDelete();
            } else {
                $table->unsignedBigInteger('advanced_course_id')->nullable();
            }
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('project_url')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status')->default('pending_review');
            $table->text('instructor_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->text('admin_notes')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_projects');
    }
};
