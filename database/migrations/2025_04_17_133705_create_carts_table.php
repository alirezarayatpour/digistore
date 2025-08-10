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
        Schema::connection('mysql-products')->create('carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('digistore.users');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->foreign('vendor_id')->references('id')->on('digistore.users');
            $table->bigInteger('price');
            $table->enum('status',['done', 'doing', 'cancelled', 'sending']);
            $table->timestamps();
        });

        Schema::connection('mysql-products')->create('items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('digistore.users');
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('digistore.users');
            $table->unsignedBigInteger('cart_id')->nullable();
            // $table->foreign('cart_id')->references('id')->on('digistore_products.carts');
            // $table->unsignedBigInteger('order_id')->nullable();
            $table->foreign('order_id')->references('id')->on('digistore_products.orders');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('digistore_products.products');
            $table->string('price');
            $table->integer('number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql-products')->dropIfExists('items');
        Schema::connection('mysql-products')->dropIfExists('carts');
    }
};
