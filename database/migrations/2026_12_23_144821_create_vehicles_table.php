<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('fleet_number')->unique();
            $table->string('vehicle_type')->default('Pet Transportation Van');
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('weight_capacity')->nullable();
            $table->string('load_volume')->nullable();
            $table->unsignedTinyInteger('space_utilization')->default(65);
            $table->string('temperature_control')->nullable();
            $table->string('gps_tracker_id')->nullable();
            $table->decimal('rating', 2, 1)->default(4.9);
            $table->string('status')->default('available'); // available, in_transit, maintenance
            $table->text('specifications')->nullable();
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
