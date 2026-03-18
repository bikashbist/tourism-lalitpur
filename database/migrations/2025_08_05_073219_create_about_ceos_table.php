<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('about_ceos', function (Blueprint $table) {
            $table->id();
            $table->json('title'); // Changed to json for multilingual
            $table->json('short_description')->nullable(); // Changed to json for multilingual
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('order')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('about_ceos');
    }
};