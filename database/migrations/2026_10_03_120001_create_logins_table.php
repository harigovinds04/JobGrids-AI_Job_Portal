<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('logins', function (Blueprint $table) {
            $table->id();
            $table->string('email', 191)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'employee', 'employer']);
            $table->enum('status', ['pending', 'active', 'inactive', 'rejected']);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('verification_code', 6)->nullable();
            $table->timestamp('code_expires_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role', 'status']);
        });

        // 1. Backfill from admins
        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'email')) {
            $admins = DB::table('admins')->get();
            foreach ($admins as $admin) {
                DB::table('logins')->insert([
                    'email'             => $admin->email,
                    'password'          => $admin->password,
                    'role'              => 'admin',
                    'status'            => 'active',
                    'email_verified_at' => $admin->created_at ?? now(),
                    'created_at'        => $admin->created_at ?? now(),
                    'updated_at'        => $admin->updated_at ?? now(),
                ]);
            }
        }

        // 2. Backfill from employees
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'email')) {
            $employees = DB::table('employees')->get();
            foreach ($employees as $employee) {
                $status = strtolower($employee->status ?? 'inactive') === 'active' ? 'active' : 'inactive';
                DB::table('logins')->insert([
                    'email'             => $employee->email,
                    'password'          => $employee->password,
                    'role'              => 'employee',
                    'status'            => $status,
                    'email_verified_at' => $employee->email_verified_at,
                    'verification_code' => $employee->verification_code,
                    'code_expires_at'   => $employee->code_expires_at,
                    'created_at'        => $employee->created_at ?? now(),
                    'updated_at'        => $employee->updated_at ?? now(),
                ]);
            }
        }

        // 3. Backfill from employers
        if (Schema::hasTable('employers') && Schema::hasColumn('employers', 'email')) {
            $employers = DB::table('employers')->get();
            foreach ($employers as $employer) {
                $rawStatus = strtolower($employer->status ?? 'pending');
                $status = match ($rawStatus) {
                    'approved' => 'active',
                    'rejected' => 'rejected',
                    default    => 'pending',
                };

                DB::table('logins')->insert([
                    'email'             => $employer->email,
                    'password'          => $employer->password,
                    'role'              => 'employer',
                    'status'            => $status,
                    'email_verified_at' => ($status === 'active') ? ($employer->created_at ?? now()) : null,
                    'created_at'        => $employer->created_at ?? now(),
                    'updated_at'        => $employer->updated_at ?? now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logins');
    }
};
