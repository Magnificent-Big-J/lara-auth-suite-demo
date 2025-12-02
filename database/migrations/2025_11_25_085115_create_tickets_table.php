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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->string('subject');
            $table->text('description');

            // status & priority as strings (we’ll map to PHP enums in the model)
            $table->string('status', 50)->default('open');      // open, in_progress, on_hold, closed
            $table->string('priority', 50)->default('medium');  // low, medium, high, urgent

            // Optional category (nullable, and becomes null if category is deleted)
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('ticket_categories')
                ->nullOnDelete();

            // Who created the ticket (customer/end user)
            $table->foreignId('requester_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Which agent is currently responsible
            $table->foreignId('assignee_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('closed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Helpful indexes
            $table->index(['status']);
            $table->index(['priority']);
            $table->index(['requester_id']);
            $table->index(['assignee_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
