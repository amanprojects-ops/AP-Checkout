<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('transactionId', 100)->nullable();
            $table->string('status', 50)->nullable();
            $table->string('order_id', 100)->nullable();
            $table->string('vpa', 100)->nullable();
            $table->string('paymentApp', 50)->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('user_token', 64)->nullable();
            $table->string('UTR', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('user_name', 100)->nullable();
            $table->string('merchantTransactionId', 100)->unique()->nullable();
            $table->string('transactionNote', 255)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
