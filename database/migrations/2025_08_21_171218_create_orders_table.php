<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->decimal('total_order', 8, 2)->nullable();
            $table->string('name');
            $table->string('phone_number');
            $table->string('city');
            $table->string('address');
            $table->foreignId('delivery_area_id')->nullable()->constrained('delivery_areas')->onDelete('set null');
            $table->enum('status', ['pending', 'returned', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
