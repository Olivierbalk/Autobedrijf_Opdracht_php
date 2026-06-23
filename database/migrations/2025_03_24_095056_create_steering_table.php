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
        Schema::create('steering', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('shape');
            $table->string('special_adjustment')->nullable();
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
        Schema::dropIfExists('steering');
    }
};
