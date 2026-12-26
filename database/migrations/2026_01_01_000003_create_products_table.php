<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('sku_prefix', 40)->index();
            $table->string('short_description', 320)->nullable();
            $table->text('description');
            $table->text('fabric_and_care')->nullable();
            $table->decimal('base_price_inr', 10, 2);
            $table->decimal('sale_price_inr', 10, 2)->nullable();
            $table->decimal('base_price_usd', 10, 2)->nullable();
            $table->decimal('sale_price_usd', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('is_best_seller')->default(false);
            $table->string('meta_title', 160)->nullable();
            $table->string('meta_description', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_active', 'is_new_arrival']);
            $table->index(['is_active', 'is_best_seller']);
            $table->index(['is_active', 'is_featured']);
            $table->index(['is_active', 'base_price_inr']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
