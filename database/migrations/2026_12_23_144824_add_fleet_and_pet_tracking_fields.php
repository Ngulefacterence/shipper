<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->foreignId('vehicle_id')->nullable()->after('status')->constrained('vehicles')->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->after('vehicle_id')->constrained('drivers')->nullOnDelete();
            $table->string('pet_breed')->nullable()->after('package_category');
            $table->string('estimated_arrival_time')->nullable()->after('estimated_delivery_date');
            $table->text('delay_notice')->nullable()->after('estimated_arrival_time');
            $table->decimal('origin_lat', 10, 7)->nullable()->after('origin');
            $table->decimal('origin_lng', 10, 7)->nullable()->after('origin_lat');
            $table->decimal('destination_lat', 10, 7)->nullable()->after('destination');
            $table->decimal('destination_lng', 10, 7)->nullable()->after('destination_lat');
            $table->decimal('current_lat', 10, 7)->nullable()->after('current_location');
            $table->decimal('current_lng', 10, 7)->nullable()->after('current_lat');
            $table->string('current_speed')->nullable()->after('current_lng');
            $table->string('distance_remaining')->nullable()->after('current_speed');
            $table->string('temperature_range')->nullable()->after('notes');
            $table->timestamp('last_welfare_check_at')->nullable()->after('temperature_range');
            $table->text('welfare_notes')->nullable()->after('last_welfare_check_at');
            $table->timestamp('confirmed_by_customer_at')->nullable()->after('welfare_notes');
            $table->string('confirmed_by_name')->nullable()->after('confirmed_by_customer_at');
            $table->text('confirmed_by_note')->nullable()->after('confirmed_by_name');
        });

        Schema::table('shipment_updates', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('remark');
            $table->decimal('latitude', 10, 7)->nullable()->after('photo_path');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });
    }

    public function down(): void
    {
        Schema::table('shipment_updates', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'latitude', 'longitude']);
        });

        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['driver_id']);
            $table->dropColumn([
                'vehicle_id',
                'driver_id',
                'pet_breed',
                'estimated_arrival_time',
                'delay_notice',
                'origin_lat',
                'origin_lng',
                'destination_lat',
                'destination_lng',
                'current_lat',
                'current_lng',
                'current_speed',
                'distance_remaining',
                'temperature_range',
                'last_welfare_check_at',
                'welfare_notes',
                'confirmed_by_customer_at',
                'confirmed_by_name',
                'confirmed_by_note',
            ]);
        });
    }
};
