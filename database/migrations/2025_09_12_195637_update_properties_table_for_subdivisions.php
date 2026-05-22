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
        Schema::table('properties', function (Blueprint $table) {
            // Add new columns for subdivision-based properties
            $table->foreignId('subdivision_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('house_model_name')->nullable();
            $table->integer('storey')->nullable();
            $table->json('unit_specifications')->nullable(); // JSON field for specifications like bedrooms, bathrooms, etc.
            
            // Remove old columns that are no longer needed
            $table->dropColumn(['property_type', 'availability', 'location_city', 'location_barangay']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            // Restore old columns
            $table->string('property_type');
            $table->enum('availability', ['for sale', 'for rent']);
            $table->string('location_city');
            $table->string('location_barangay')->nullable();
            
            // Remove new columns
            $table->dropForeign(['subdivision_id']);
            $table->dropColumn(['subdivision_id', 'house_model_name', 'storey', 'unit_specifications']);
        });
    }
};