<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('job_id')->constrained('jobs')->onDelete('cascade');
            $table->unsignedTinyInteger('match_score'); // Score from 0 to 100
            $table->text('match_reason')->nullable();
            $table->json('matched_skills')->nullable();
            $table->json('missing_skills')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'job_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_recommendations');
    }
};