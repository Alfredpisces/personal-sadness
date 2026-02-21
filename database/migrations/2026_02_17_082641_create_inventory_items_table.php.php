<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->decimal('price', 10, 2);
            $table->decimal('cost', 10, 2);
            $table->integer('current_stock')->default(0);
            $table->integer('par_level'); // Ideal stock level
            $table->integer('reorder_point'); // When to reorder (e.g., 25% of par level)
            $table->integer('reorder_quantity'); // How much to order
            $table->timestamps();

            $table->index('category');
            $table->index('current_stock');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
