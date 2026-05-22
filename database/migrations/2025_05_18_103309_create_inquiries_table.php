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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade'); // Foreign key to the properties table
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->enum('occupation_type', ['locally_employed', 'ofw_seaman', 'business_owner'])->nullable();
            $table->enum('status', ['pending', 'Confirmed', 'Declined', 'Rescheduled'])->default('pending');
            $table->integer('status_change_count')->default(0); // Track how many times status has been changed
            $table->text('message')->nullable();
            $table->date('viewing_date')->nullable();
            $table->time('viewing_time')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};