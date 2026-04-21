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

            // Relations
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');

            // Student Details
            $table->string('name');
            $table->string('email');
            $table->string('mobile');
            $table->string('qualification');
            $table->string('city');
            $table->string('state');

            // Pricing
            $table->integer('original_price');
            $table->integer('final_price');

            // Payment
            $table->string('razorpay_order_id')->nullable();
            $table->string('payment_id')->nullable();
            $table->string('status')->default('pending');
            // pending, paid, failed

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
