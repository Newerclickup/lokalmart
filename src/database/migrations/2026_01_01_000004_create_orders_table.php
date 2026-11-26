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
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->unsignedBigInteger('total_price');
            $table->enum('status', [
                'pending_payment',
                'processing',
                'shipped',
                'completed',
                'cancelled',
            ])->default('pending_payment');
            $table->enum('payment_status', [
                'unpaid',
                'paid_simulated',
                'cancelled',
            ])->default('unpaid');
            $table->text('shipping_address');
            $table->string('payment_method_simulation')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
