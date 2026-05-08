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
        // Central entity for the courier system
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code')->unique(); // Unique code for users to track
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // Customer
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade'); // Hub taking the order
            $table->decimal('weight', 8, 2); // In KG
            $table->decimal('cost', 10, 2); // Shipping fee calculated dynamically
            $table->string('current_status')->default('Pending'); // E.g., Dispatched, In-Transit
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
