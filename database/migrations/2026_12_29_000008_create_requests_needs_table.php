<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('requests_needs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained('shelters')->restrictOnDelete();
            $table->foreignId('need_type_id')->constrained('types_need')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->decimal('quantity_requested', 12, 2)->unsigned();
            $table->decimal('quantity_received', 12, 2)->unsigned()->default(0);
            $table->enum('urgency', ['urgent', 'high', 'normal']);
            $table->text('description')->nullable();
            $table->enum('status', ['new', 'in_progress', 'received', 'partially_closed', 'cancelled'])->default('new');
            $table->string('close_reason', 255)->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->char('idempotency_key', 36)->unique();
            $table->timestamps();

            $table->index(['shelter_id', 'status']);
            $table->index(['urgency', 'created_at']); // FR-22 ordering
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests_needs');
    }
};
