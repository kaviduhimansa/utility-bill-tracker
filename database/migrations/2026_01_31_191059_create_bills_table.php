<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            // 1. Link the bill to a user (Important for Multi-user systems)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // 2. Bill Details
            $table->string('title');            // e.g., "Electricity - Jan"
            $table->string('category');         // e.g., Water, Electricity, Internet
            $table->decimal('amount', 10, 2);   // Price (up to 99,999,999.99)
            $table->date('due_date');           // When to pay
            
            // 3. Status Tracking
            $table->enum('status', ['Pending', 'Paid', 'Overdue'])->default('Pending');
            
            // 4. Notification Tracker
            $table->boolean('sms_sent')->default(false);
            
            $table->timestamps(); // Adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
