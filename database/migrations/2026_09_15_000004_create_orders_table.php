<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 100)->unique();
            $table->string('user_token', 64)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['PENDING', 'SUCCESS', 'FAILURE', 'EXPIRED'])->default('PENDING');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('utr', 100)->nullable();
            $table->string('plan_id', 100)->nullable();
            $table->string('customer_name', 255)->nullable();
            $table->string('customer_mobile', 20)->nullable();
            $table->text('redirect_url')->nullable();
            $table->text('remark1')->nullable();
            $table->text('remark2')->nullable();
            $table->text('gateway_txn')->nullable();
            $table->string('method', 50)->nullable();
            $table->string('HDFC_TXNID', 100)->nullable();
            $table->text('upiLink')->nullable();
            $table->text('description')->nullable();
            $table->string('byteTransactionId', 100)->nullable();
            $table->string('paytm_txn_ref', 100)->nullable();
            $table->string('user_mode', 5)->default('1'); // Fix: was missing in old schema
            $table->dateTime('create_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
