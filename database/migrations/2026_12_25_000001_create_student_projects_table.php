<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('student_name', 150);
            $table->string('study_program', 150)->nullable();
            $table->smallInteger('year')->nullable();
            $table->text('description');
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('repository_url', 255)->nullable();
            $table->string('demo_url', 255)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_projects');
    }
};
