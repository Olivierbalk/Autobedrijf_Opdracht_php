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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('chassis_id')->constrained('chassis')->onDelete('cascade');
            $table->foreignId('steering_id')->constrained('steering')->onDelete('cascade');
            $table->foreignId('seats_id')->nullable()->constrained('seats')->onDelete('cascade');
            $table->foreignId('wheels_id')->constrained('wheels')->onDelete('cascade');
            $table->foreignId('drivetrain_id')->constrained('drivetrain')->onDelete('cascade');
            $table->integer('build_time');
            $table->string('status');
            $table->timestamps();
            $table->softDeletes()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
