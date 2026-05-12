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
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('origin_city');
            $table->string('origin_province', 32);
            $table->string('destination_city');
            $table->string('destination_province', 32);
            $table->timestamp('scheduled_pickup_at')->nullable();
            $table->timestamp('scheduled_dropoff_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->enum('status', ['planned', 'in_transit', 'delivered', 'cancelled'])->default('planned');
            $table->decimal('distance_km', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['status', 'scheduled_pickup_at']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};

