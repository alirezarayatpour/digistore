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
        Schema::connection('mysql-settings')->create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('alt');
            $table->string('image')->nullable();
            $table->string('link')->nullable();
            $table->enum('position', ['bannerTop', 'slider', 'banner4', 'banner2Top', 'banner2Bottom', 'bannerBottom']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql-settings')->dropIfExists('sliders');
    }
};
