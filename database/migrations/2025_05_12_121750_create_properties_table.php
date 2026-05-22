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
        Schema::create('properties', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('location_city'); // City of the property
            $table->string('location_barangay')->nullable(); // Barangay of the property (can be optional)
            $table->string('property_type'); // Type of property (house, condo, lot, etc.)
            $table->decimal('price', 10, 2); // Price of the property (up to 10 digits, 2 decimal places)
            $table->enum('availability', ['for sale', 'for rent']); // Availability status
            $table->text('description')->nullable(); // Detailed description of the property
            // $table->string('image')->nullable(); Path to the property image
            // NOTE: In MySQL, `after()` is only supported for ALTER TABLE.
            // When defining columns inside `Schema::create(...)`, we must not use `after()`.
            // Column order is determined by the order of declarations below.
            $table->decimal('lot_square_meters', 10, 2)->nullable();
            $table->decimal('floor_square_meters', 10, 2)->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['active', 'sold', 'rented'])->default('active'); // Current status of the property
            $table->timestamps(); // Created_at and updated_at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};