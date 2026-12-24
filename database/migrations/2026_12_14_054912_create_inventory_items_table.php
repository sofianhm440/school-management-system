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
        Schema::create('inventory_items', function (Blueprint $table) {
    $table->id();

    $table->string('item_code')->unique();

    $table->string('name');

    $table->string('category');

    $table->unsignedInteger('quantity')->default(0);

    $table->string('unit')->default('unit');

    $table->string('condition')->default('good');

    $table->string('location')->nullable();

    $table->date('purchase_date')->nullable();

    $table->decimal('purchase_price', 12, 2)->nullable();

    $table->text('description')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};