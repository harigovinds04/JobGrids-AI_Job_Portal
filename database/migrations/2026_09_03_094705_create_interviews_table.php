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
        Schema::create('interviews', function (Blueprint $table) {
            $table->id('interview_id');
            $table->unsignedBigInteger('application_id');
            $table->date('interview_date');
            $table->string('interview_time');
            $table->string('interview_mode');
            $table->string('interview_link')->nullable();
            $table->string('interview_status')->default('Pending Admin Approval');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('application_id')->references('application_id')->on('applications')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};