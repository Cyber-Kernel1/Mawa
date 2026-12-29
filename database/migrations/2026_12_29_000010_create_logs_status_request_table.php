<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Append-only (FR-30 / BR-09): one row per event; each receipt batch has its own row.
return new class extends Migration {
    public function up(): void
    {
        Schema::create('logs_status_request', function (Blueprint $table) {
            $table->id();
            $table->foreignId('needs_request_id')->constrained('requests_needs')->restrictOnDelete();
            $table->foreignId('contribution_id')->nullable()->constrained('contributions')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('event_type', [
                'created', 'updated', 'contribution_added', 'contribution_edited',
                'contribution_withdrawn', 'batch_received', 'external_receipt',
                'released', 'closed', 'cancelled',
            ]);
            $table->string('status_old', 30)->nullable();
            $table->string('status_new', 30)->nullable();
            $table->char('batch_id', 36)->nullable();      // idempotency per receipt batch (BR-06)
            $table->decimal('quantity', 12, 2)->nullable();
            $table->date('received_on')->nullable();
            $table->string('reference_batch', 150)->nullable(); // document number, required for external receipts
            $table->timestamp('created_at')->useCurrent();     // no updated_at: append-only

            $table->index(['needs_request_id', 'created_at']);
            $table->index('batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs_status_request');
    }
};
