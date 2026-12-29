<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('phone_official', 20);
            // FR-05: a new organization stays pending until the admin approves it
            $table->enum('status', ['pending', 'approved', 'suspended'])->default('pending');
            $table->string('status_reason', 255)->nullable(); // required when suspended (enforced in app)
            $table->timestamp('status_changed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
