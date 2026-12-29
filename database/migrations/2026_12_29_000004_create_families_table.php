<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained('shelters')->restrictOnDelete();
            $table->text('phone');                  // encrypted at application level (NFR-07)
            $table->date('arrival_date');
            $table->enum('residence_status', ['active', 'departed'])->default('active');
            $table->date('departed_at')->nullable();
            // Consent is mandatory before saving (FR-11, BR-02 context)
            $table->foreignId('consent_confirmed_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('consent_confirmed_at');
            $table->char('idempotency_key', 36)->unique(); // NFR-04
            $table->softDeletes();                         // FR-43: logical delete for wrong entries
            $table->timestamps();

            $table->index(['shelter_id', 'residence_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('families');
    }
};
