<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable();
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable();
            }

            if (! Schema::hasColumn('products', 'name')) {
                $table->string('name')->nullable();
            }

            if (! Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }

            if (! Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 10, 2)->nullable();
            }

            if (! Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(0);
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable();
            }

            if (! Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->nullable();
            }

            if (! Schema::hasColumn('orders', 'quantity')) {
                $table->integer('quantity')->default(1);
            }

            if (! Schema::hasColumn('orders', 'total_price')) {
                $table->decimal('total_price', 10, 2)->nullable();
            }

            if (! Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('Pending');
            }
        });
    }

    public function down(): void
    {
        //
    }
};
