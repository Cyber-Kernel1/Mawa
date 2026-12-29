<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Admin has no shelter/organization (BR-01)
            $table->foreignId('shelter_id')->nullable()->constrained('shelters')->restrictOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
            // Visitor has no account (public directory), so it is not in this enum
            $table->enum('role', [
                'admin', 'shelter_manager', 'data_entry', 'organization', 'team_leader', 'guard',
            ]);
            $table->string('name', 150);
            $table->string('email', 191)->unique();
            $table->string('password', 255);
            $table->enum('status', ['pending', 'active', 'disabled'])->default('pending');
            $table->char('activation_token_hash', 64)->nullable(); // FR-01: single-use activation link
            $table->timestamp('activation_expires_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();          // FR-19 / alerts
            $table->json('absences')->nullable();                   // FR-51: absence days (per user)
            $table->json('shifts')->nullable();                     // FR-52: guard shifts
            $table->rememberToken();
            $table->timestamps();

            $table->index(['shelter_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
