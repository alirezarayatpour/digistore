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
        Schema::connection('mysql-settings')->create('footers', function (Blueprint $table) {
            $table->id();
            $table->string('upLabel')->nullable();
            $table->string('phoneLabel')->nullable();
            $table->string('supportLabel')->nullable();
            $table->string('widgetLabel1')->nullable();
            $table->string('widgetLabel2')->nullable();
            $table->string('widgetLabel3')->nullable();
            $table->string('socialLabel')->nullable();
            $table->string('rssLabel')->nullable();
            $table->string('aboutHeadLabel')->nullable();
            $table->text('aboutBodyLabel')->nullable();
            $table->text('copyright')->nullable();

            //! Social Media
            $table->string('phone')->nullable();
            $table->string('socialIcon1')->nullable();
            $table->string('socialLink1')->nullable();
            $table->string('socialIcon2')->nullable();
            $table->string('socialLink2')->nullable();
            $table->string('socialIcon3')->nullable();
            $table->string('socialLink3')->nullable();
            $table->string('socialIcon4')->nullable();
            $table->string('socialLink4')->nullable();
            $table->string('socialIcon5')->nullable();
            $table->string('socialLink5')->nullable();
            $table->string('socialIcon6')->nullable();
            $table->string('socialLink6')->nullable();

            //! Namad
            $table->string('enamad')->nullable();
            $table->string('linkApp1')->nullable();
            $table->string('imageApp1')->nullable();
            $table->string('linkApp2')->nullable();
            $table->string('imageApp2')->nullable();
            $table->string('linkApp3')->nullable();
            $table->string('imageApp3')->nullable();
            $table->string('linkApp4')->nullable();
            $table->string('imageApp4')->nullable();

            $table->timestamps();
        });

        Schema::connection('mysql-settings')->create('footer-logos', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image')->nullable();
            $table->enum('type', ['top', 'bottom']);
            $table->boolean('isActive')->default(1);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::connection('mysql-settings')->create('footer-menus', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('url');
            $table->enum('type', ['widgetLabel1', 'widgetLabel2', 'widgetLabel3']);
            $table->boolean('isActive')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql-settings')->dropIfExists('footers');
        Schema::connection('mysql-settings')->dropIfExists('footer-logos');
        Schema::connection('mysql-settings')->dropIfExists('footer-menus');
    }
};
