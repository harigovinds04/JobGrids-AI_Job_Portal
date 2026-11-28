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
        Schema::create('resume_analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('job_id', 191)->nullable();
            $table->string('resume_path')->nullable();
            $table->string('resume_name')->nullable();
            $table->string('file_type', 20)->default('pdf');
            $table->unsignedTinyInteger('ats_score')->default(0);
            $table->json('score_breakdown')->nullable();
            $table->text('executive_summary')->nullable();
            $table->json('identified_skills')->nullable();
            $table->json('strengths')->nullable();
            $table->json('weaknesses')->nullable();
            $table->json('suggestions')->nullable();
            $table->json('missing_keywords')->nullable();
            $table->string('plan_type', 20)->default('free'); // 'free' or 'pro'
            $table->timestamps();

            $table->foreign('job_id')->references('job_id')->on('jobs')->nullOnDelete();
            $table->index(['employee_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume_analyses');
    }
};
