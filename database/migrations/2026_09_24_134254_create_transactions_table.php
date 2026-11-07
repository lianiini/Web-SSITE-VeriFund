<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
        
            $table->enum('type', ['balance','expense']);

            $table->decimal('amount', 12, 2);
            $table->string('title');
            $table->string('category')->nullable();
            $table->timestamp('transaction_date');

            $table->string('payment_method')->nullable();
            $table->string('receipt_number')->nullable();
            $table->string('receipt_photo')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};