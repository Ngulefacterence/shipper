<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('license_number')->nullable();
            $table->string('certification')->nullable();
            $table->unsignedTinyInteger('years_experience')->default(5);
            $table->decimal('rating', 2, 1)->default(4.9);
            $table->string('status')->default('available'); // available, on_duty, off_duty
            $table->text('bio')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
