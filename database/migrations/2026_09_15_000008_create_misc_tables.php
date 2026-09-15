<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_links', function (Blueprint $table) {
            $table->id();
            $table->string('link_token', 100)->unique();
            $table->string('order_id', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('callback_report', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 100)->nullable();
            $table->text('request_url')->nullable();
            $table->text('response')->nullable();
            $table->string('user_token', 64)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('name', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('store_id', function (Blueprint $table) {
            $table->id();
            $table->string('user_token', 64)->nullable();
            $table->text('unitId')->nullable();
            $table->text('roleName')->nullable();
            $table->text('groupValue')->nullable();
            $table->text('groupId')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_id');
        Schema::dropIfExists('callback_report');
        Schema::dropIfExists('payment_links');
    }
};
