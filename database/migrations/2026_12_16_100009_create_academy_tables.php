<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('summary', 500)->nullable();
            $table->longText('description');
            $table->string('level', 20)->default('beginner'); // CourseLevel
            $table->string('duration', 100)->nullable();       // ex. « 6 semaines »
            $table->date('starts_at')->nullable();
            $table->unsignedSmallInteger('seats')->default(0);
            $table->string('price_info')->nullable();
            $table->boolean('is_open')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('academy_courses')->cascadeOnDelete();
            $table->string('full_name', 150);
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->text('motivation')->nullable();
            $table->string('status', 20)->default('pending'); // EnrollmentStatus
            $table->timestamps();

            $table->index(['course_id', 'status']);
            $table->unique(['course_id', 'email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('academy_courses');
    }
};
