<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activities_team', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_team_id')->constrained('teams_shelter')->restrictOnDelete();
            // Kept even after the creator's account is disabled (FR-40, ERD relation 23)
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('title', 150);
            $table->date('activity_date');
            $table->time('activity_time');
            $table->string('location', 255)->nullable();
            $table->enum('status', ['scheduled', 'done', 'cancelled'])->default('scheduled');
            $table->unsignedTinyInteger('participants_count')->nullable();
            $table->timestamps();

            $table->index(['shelter_team_id', 'activity_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities_team');
    }
};
