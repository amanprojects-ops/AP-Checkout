<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop default Laravel users table and recreate with all UPI Gateway fields
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile', 20)->unique();
            $table->enum('role', ['User', 'Admin'])->default('User');
            $table->string('password');
            $table->enum('is_otp', ['YES', 'NO'])->default('NO');
            $table->string('otp', 6)->nullable();
            $table->dateTime('otp_expiry')->nullable();
            $table->enum('whatsapp_alert', ['YES', 'NO'])->default('NO');
            $table->enum('email_alert', ['YES', 'NO'])->default('NO');
            $table->string('email')->unique()->nullable();
            $table->string('company')->nullable();
            $table->string('pin', 10)->nullable();
            $table->string('pan', 20)->nullable();
            $table->string('aadhaar', 20)->nullable();
            $table->string('location')->nullable();
            $table->string('user_token', 64)->unique()->nullable();
            $table->date('expiry')->nullable();
            $table->text('callback_url')->nullable();
            $table->text('bptoken')->nullable();
            $table->text('upiid')->nullable();
            $table->integer('acc_lock')->default(0);
            $table->string('acc_ban', 10)->default('off');
            $table->text('upi_id')->nullable()->comment('UPI ID for PhonePe');
            $table->string('phonepe_connected', 3)->default('No');
            $table->string('hdfc_connected', 3)->default('No');
            $table->string('paytm_connected', 3)->default('No');
            $table->string('bharatpe_connected', 3)->default('No');
            $table->string('googlepay_connected', 3)->default('No');
            $table->enum('mobikwik_connected', ['Yes', 'No'])->default('No');
            $table->enum('sbi_connected', ['Yes', 'No'])->default('No');
            $table->enum('freecharge_connected', ['Yes', 'No'])->default('No');
            $table->string('amazonpay_connected', 3)->default('No');
            $table->string('instance_id', 50)->nullable();
            $table->string('instance_secret', 50)->nullable();
            $table->string('fixed_navbar', 50)->nullable();
            $table->string('fixed_layout', 50)->nullable();
            $table->string('sidebar_layout', 50)->nullable();
            $table->string('box_style', 50)->nullable();
            $table->string('theme_color', 50)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
