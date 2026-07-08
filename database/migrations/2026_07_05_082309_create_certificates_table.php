<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('certificate_code')->unique();
            $table->string('student_name');
            $table->string('course_title');
            $table->string('academy_name');
            $table->unsignedTinyInteger('completion_percentage')->default(0);
            $table->date('completion_date');
            $table->unsignedSmallInteger('duration_weeks');
            $table->enum('status', ['verified', 'pending'])->default('pending');
            $table->string('video_url')->nullable();
            $table->string('pdf_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
