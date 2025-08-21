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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 8, 2);
            $table->text('description');
            $table->foreignId(column: 'category_id')->constrained('categories')->onDelete('cascade'); 
            $table->integer('stock'); 
            $table->string('image'); 
            $table->foreignId(column: 'company_id')->constrained('companies')->onDelete('cascade'); 
            $table->integer('number_click')->default(0);
            $table->decimal('offer_price', 10, 2)->nullable();
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};