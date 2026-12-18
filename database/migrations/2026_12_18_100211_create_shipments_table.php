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

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('sender_name');
            $table->string('sender_phone', 20);
            $table->string('origin_city');
            $table->text('pickup_address');

            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->string('destination_city');
            $table->text('destination_address');

            $table->string('item_type');
            $table->text('item_description')->nullable();
            $table->string('vehicle_type');

            $table->decimal('estimated_price', 12, 2)->default(0);
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};