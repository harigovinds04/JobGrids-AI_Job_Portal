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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('full_name');
            $table->string('login_id')->unique();      
            $table->string('email')->unique();
            $table->string('phone', 15)->unique();
            $table->string('password');

            // Profile
            $table->string('profile_image')->nullable(); // Profile Image
            $table->string('resume')->nullable();

            // Address
            $table->text('address')->nullable();

            // Professional Information
            $table->string('highest_qualification')->nullable();
            $table->string('specialization')->nullable();
            $table->text('details')->nullable();
            $table->unsignedInteger('work_experience')->default(0);
            $table->string('title')->nullable();

            // Skills
            $table->json('skills')->nullable();

            // Email Verification
            $table->string('verification_code', 6)->nullable();
            $table->timestamp('code_expires_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();

            // Account Status
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->timestamp('reg_date')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};