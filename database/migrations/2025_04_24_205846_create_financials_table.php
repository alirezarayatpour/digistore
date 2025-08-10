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
        Schema::connection('mysql-products')->create('financials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('digistore.users');
            $table->unsignedBigInteger('item_id');
            $table->foreign('item_id')->references('id')->on('digistore_products.items');
            $table->unsignedBigInteger('price');
            $table->enum('status', ['paid', 'unpaid']);
            $table->timestamps();
        });

        Schema::connection('mysql-products')->create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('digistore.users');
            $table->unsignedBigInteger('price');
            $table->enum('status', ['paid', 'unpaid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql-products')->dropIfExists('payments');
        Schema::connection('mysql-products')->dropIfExists('financials');
    }
};
