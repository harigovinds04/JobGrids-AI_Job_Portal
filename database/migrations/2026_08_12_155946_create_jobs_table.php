<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
           $table->id();
            $table->string('job_id')->unique();
            $table->foreignId('employer_id')
                  ->constrained('employers')
                  ->onDelete('cascade');

            $table->string('job_title');
            $table->text('job_description');

            $table->foreignId('subcategory_id')
                ->constrained('subcategories', 'subcategory_id')
                ->onDelete('cascade');

            $table->foreignId('location_id')
                  ->constrained('locations')
                  ->onDelete('cascade');

            $table->string('experience_required');
            $table->string('employment_type');
            $table->string('qualification');
            $table->json('skills');
            $table->decimal('salary', 10, 2);
            $table->integer('no_of_vacancies');
            $table->date('last_apply_date');
            $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};