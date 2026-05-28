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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('user_uuid')->nullable();
            $table->integer('user_type')->nullable();
            $table->string('email')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('vpassword')->nullable();
            $table->string('phone_number')->nullable();
            $table->integer('gender')->nullable()->comment('1 For Male | 2 For Female | 3 Others');
            $table->date('dob')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->string('pin_code')->nullable();
            $table->longText('profile_picture')->nullable();
            $table->integer('user_status')->nullable()->comment('1 For Active | 0 For Inactive');
            $table->integer('is_verified')->nullable()->comment('1 For Verifed | 0 For Unverified');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('added_by_type')->nullable();
            $table->integer('updated_by_type')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->integer('email_otp')->nullable();
            $table->integer('phone_otp')->nullable();
            $table->integer('email_otp_verified')->nullable();
            $table->integer('phone_otp_verified')->nullable();
            $table->integer('pur_plan_id')->nullable();
            $table->integer('pur_plan_sdate')->nullable();
            $table->integer('pur_plan_edate')->nullable();
            $table->integer('is_deleted')->nullable();
            $table->dateTime('deleted_at')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('admin_uuid')->nullable();
            $table->integer('role_id')->nullable();
            $table->integer('admin_type')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->longText('profile_picture')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('vpassword')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('admin_status')->comment('1: Active, 0: Inactive')->nullable();
            $table->dateTime('last_login')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('token')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
