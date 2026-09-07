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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('pickup_address');
            $table->string('dropoff_address');
            $table->dateTime('scheduled_at');
            
            $table->enum('status', [
                'pending',    // Unassigned
                'assigned',   // Assigned to driver
                'en_route',   // Driver en route to pickup
                'arrived',    // Driver arrived at pickup
                'in_transit', // Passenger onboard
                'completed',  // Dropped off
                'canceled'
            ])->default('pending');

            $table->text('trip_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
