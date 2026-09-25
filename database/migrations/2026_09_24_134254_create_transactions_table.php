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

            $table->enum('type', [
                'income',
                'expense'
            ]);

            $table->decimal('amount', 12, 2);

            $table->string('title');

            $table->string('category')->nullable();

            $table->string('student_name')->nullable();

            $table->string('student_id')->nullable();

            $table->string('payment_type')->nullable();

            $table->string('payment_method')->nullable();

            $table->string('receipt_number')->nullable();

            $table->string('receipt_photo')->nullable();

            $table->text('description')->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('transaction_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};