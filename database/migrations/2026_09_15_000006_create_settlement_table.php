<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settlement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('userid')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('utr_no', 50)->nullable();
            $table->tinyInteger('status')->default(0);
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlement');
    }
};
