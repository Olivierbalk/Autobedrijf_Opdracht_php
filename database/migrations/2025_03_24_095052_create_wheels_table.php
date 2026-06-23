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
        Schema::create('wheels', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('type_of_tire');
            $table->integer('diameter');
            $table->integer('amount');
            $table->text('suitable_for'); //dit moet een lijst worden met mogelijk chassis
            $table->integer('time');
            $table->integer('price');
            $table->string('image_URL');
            $table->timestamps();
            $table->softDeletes()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wheels');
    }
};
