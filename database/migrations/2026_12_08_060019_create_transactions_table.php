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

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('invoice_number')->unique();
            $table->string('customer_name')->nullable();
            $table->string('table_number')->nullable();

            $table->enum('order_type', [
                'dine_in',
                'take_away'
            ])->default('dine_in');

            $table->decimal('subtotal', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('payment', 15, 2);
            $table->decimal('change', 15, 2)->default(0);

            $table->enum('payment_method', [
                'cash',
                'qris',
                'debit'
            ])->default('cash');

            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};