<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teams_shelter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained('shelters')->restrictOnDelete();
            // UNIQUE: one account leads at most one team (1:1). Changing the leader creates a new account (FR-39).
            $table->foreignId('leader_user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->string('name', 100);
            $table->enum('type', ['management', 'protection', 'mental_health', 'cleaning', 'activities']);
            $table->unsignedTinyInteger('members_count');
            $table->string('contact_phone', 20);
            $table->timestamps();

            $table->index('shelter_id');
        });

        // BR-08: 2 or 3 members
        DB::statement('ALTER TABLE teams_shelter ADD CONSTRAINT chk_teams_members_count CHECK (members_count BETWEEN 2 AND 3)');
    }

    public function down(): void
    {
        Schema::dropIfExists('teams_shelter');
    }
};
