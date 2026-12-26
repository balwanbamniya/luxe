<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('description', 200)->nullable();
            $table->string('type', 20)->default('percentage'); // percentage | fixed
            $table->decimal('value', 10, 2);
            $table->decimal('value_usd', 10, 2)->nullable();
            $table->decimal('min_order_inr', 10, 2)->default(0);
            $table->decimal('min_order_usd', 10, 2)->default(0);
            $table->decimal('max_discount_inr', 10, 2)->nullable();
            $table->decimal('max_discount_usd', 10, 2)->nullable();
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
