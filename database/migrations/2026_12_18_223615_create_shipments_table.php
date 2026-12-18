<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_number')->unique();
            $table->string('item_name');
            $table->string('package_category')->default('General Cargo');
            $table->text('description')->nullable();
            $table->string('freight_mode')->default('land'); // land, air, sea
            $table->string('status')->default('pending'); // pending, picked_up, in_transit, customs_clearance, out_for_delivery, delivered, on_hold
            $table->string('image_path')->nullable();
            $table->string('weight')->nullable();
            $table->string('dimensions')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('sender_name');
            $table->string('sender_email')->nullable();
            $table->string('sender_phone')->nullable();
            $table->string('origin');
            $table->string('recipient_name');
            $table->string('recipient_email');
            $table->string('recipient_phone')->nullable();
            $table->string('destination');
            $table->string('current_location')->nullable();
            $table->date('dispatch_date')->nullable();
            $table->date('estimated_delivery_date')->nullable();
            $table->string('delivery_label')->nullable();
            $table->decimal('refundable_fee_amount', 10, 2)->nullable();
            $table->string('refundable_fee_status')->default('none'); // none, pending, paid_refundable, refunded
            $table->text('refundable_fee_note')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
