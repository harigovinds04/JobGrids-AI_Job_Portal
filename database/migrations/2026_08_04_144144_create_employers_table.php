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
        Schema::create('employers', function (Blueprint $table) {
        $table->id();
        $table->string('login_id')->unique();
        $table->string('company_name');
        $table->string('employer_name');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('phone', 20);
        $table->text('address')->nullable();
        $table->string('logo')->nullable();
        $table->text('description')->nullable();
        $table->string('website')->nullable();
        $table->string('id_proof')->nullable();
        $table->enum('status', ['Pending', 'Approved', 'Rejected'])->default('Pending');
        $table->timestamp('reg_date')->useCurrent();
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employers');
    }
};
