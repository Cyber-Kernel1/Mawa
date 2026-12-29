<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shelters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            // FR-07: fixed list of Gaza governorates
            $table->enum('region', ['north_gaza', 'gaza', 'deir_al_balah', 'khan_younis', 'rafah']);
            $table->unsignedInteger('capacity');
            $table->json('services')->nullable(); // FR-10: water, electricity, clinic, kitchen, bathrooms
            $table->string('phone_contact', 20);
            // "قيد الإغلاق" = no new registrations; "معطل" = disabled
            $table->enum('status', ['active', 'closing', 'disabled'])->default('active');
            $table->timestamp('occupancy_confirmed_at')->nullable(); // FR-09
            $table->timestamps();

            $table->index(['region', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shelters');
    }
};
