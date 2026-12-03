<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('normal_price', 12, 2);
            $table->decimal('surplus_price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->dateTime('pickup_deadline');
            $table->string('image')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index(['status', 'pickup_deadline']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};