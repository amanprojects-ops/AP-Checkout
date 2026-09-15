<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Gateway token tables
        Schema::create('phonepe_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('user_token', 64)->nullable()->index();
            $table->string('phoneNumber', 20)->nullable();
            $table->text('userId')->nullable();
            $table->text('token')->nullable();
            $table->text('refreshToken')->nullable();
            $table->string('name', 100)->nullable();
            $table->text('device_data')->nullable();
            $table->string('status', 20)->default('Deactive');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('bharatpe_tokens', function (Blueprint $table) {
            $table->id();
            $table->text('user_token')->nullable();
            $table->string('phoneNumber', 20)->nullable();
            $table->string('token', 255)->nullable();
            $table->text('cookie')->nullable();
            $table->string('merchantId', 100)->nullable();
            $table->string('status', 20)->default('Deactive');
            $table->string('Upiid', 100)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('paytm_tokens', function (Blueprint $table) {
            $table->id();
            $table->text('user_token')->nullable();
            $table->string('phoneNumber', 20)->nullable();
            $table->string('MID', 100)->nullable();
            $table->string('Upiid', 100)->nullable();
            $table->string('status', 20)->default('Deactive');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('googlepay_tokens', function (Blueprint $table) {
            $table->id();
            $table->text('user_token')->nullable();
            $table->string('phoneNumber', 20)->nullable();
            $table->string('Instance_Id', 100)->nullable();
            $table->string('status', 20)->default('Deactive');
            $table->string('Upiid', 100)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('googlepay_transactions', function (Blueprint $table) {
            $table->id();
            $table->text('user_token')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('customer_name', 100)->nullable();
            $table->string('company_name', 100)->nullable();
            $table->bigInteger('utr')->nullable();
            $table->bigInteger('paymentTimestamp')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('hdfc', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->nullable();
            $table->string('seassion', 255)->nullable();
            $table->string('device_id', 255)->nullable();
            $table->string('user_token', 64)->nullable();
            $table->string('pin', 255)->nullable();
            $table->string('upi_hdfc', 100)->nullable();
            $table->string('UPI', 100)->nullable();
            $table->string('tidlist', 255)->nullable();
            $table->string('status', 50)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('mobikwik_token', function (Blueprint $table) {
            $table->id();
            $table->text('user_token')->nullable();
            $table->string('phoneNumber', 20)->nullable();
            $table->string('Authorization', 255)->nullable();
            $table->string('merchant_upi', 100)->nullable();
            $table->string('status', 20)->default('Deactive');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('sbi_token', function (Blueprint $table) {
            $table->id();
            $table->string('phoneNumber', 50)->nullable();
            $table->string('merchant_username', 100)->nullable();
            $table->text('merchant_session')->nullable();
            $table->text('merchant_csrftoken')->nullable();
            $table->string('merchant_token', 150)->nullable();
            $table->string('merchant_upi', 100)->nullable();
            $table->string('status', 30)->nullable();
            $table->string('user_token', 100)->nullable();
            $table->string('user_id', 150)->nullable();
            $table->timestamps();
        });

        Schema::create('freecharge_token', function (Blueprint $table) {
            $table->id();
            $table->string('phoneNumber', 100)->nullable();
            $table->string('user_token', 150)->nullable();
            $table->text('app_fc')->nullable();
            $table->string('Upiid', 100)->nullable();
            $table->string('status', 20)->nullable();
            $table->string('user_id', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('freecharge_token');
        Schema::dropIfExists('sbi_token');
        Schema::dropIfExists('mobikwik_token');
        Schema::dropIfExists('hdfc');
        Schema::dropIfExists('googlepay_transactions');
        Schema::dropIfExists('googlepay_tokens');
        Schema::dropIfExists('paytm_tokens');
        Schema::dropIfExists('bharatpe_tokens');
        Schema::dropIfExists('phonepe_tokens');
    }
};
