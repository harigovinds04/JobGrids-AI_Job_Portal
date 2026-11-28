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
        Schema::create('applications', function (Blueprint $table) {
            $table->id('application_id');

            // Must match the 'login_id' column type (string) on the 'employees' table
            $table->string('employee_id');

            // Must match the 'job_id' column type (string) on the 'jobs' table
            $table->string('job_id');

            $table->string('resume')->nullable();
            
            $table->enum('application_status', ['pending', 'reviewed', 'interview', 'accepted', 'rejected'])
                  ->default('pending');
                  
            $table->timestamp('applied_date')->useCurrent();
            $table->timestamps();

            // Foreign Key Constraints
            $table->foreign('employee_id')
                  ->references('login_id')
                  ->on('employees')
                  ->onDelete('cascade');

            $table->foreign('job_id')
                  ->references('job_id')
                  ->on('jobs')
                  ->onDelete('cascade');

            // Prevent duplicate applications for the same job by the same employee
            $table->unique(['employee_id', 'job_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};