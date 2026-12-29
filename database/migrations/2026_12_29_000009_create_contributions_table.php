<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('needs_request_id')->constrained('requests_needs')->restrictOnDelete();
            // NULL for an external receipt (A-29FR), which is not a commitment
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
            $table->enum('source', ['organization', 'external']);
            $table->string('external_org_name', 150)->nullable();
            $table->decimal('quantity_committed', 12, 2)->unsigned()->default(0);
            $table->decimal('quantity_received', 12, 2)->unsigned()->default(0);
            $table->decimal('quantity_released', 12, 2)->unsigned()->default(0);
            $table->dateTime('due_at')->nullable();
            $table->enum('status', [
                'in_progress', 'on_the_way', 'partially_received', 'received', 'released', 'withdrawn',
            ]);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['needs_request_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contributions');
    }
};
