<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members_family', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->restrictOnDelete();
            $table->string('full_name', 150);
            // National ID is encrypted; the HMAC hash is used for matching (NFR-07, BR-02)
            $table->text('national_id');
            $table->char('national_id_hash', 64);
            $table->unsignedTinyInteger('hash_key_version');
            // Only set while the person is an active resident; NULLs do not collide under UNIQUE
            $table->char('active_id_hash', 64)->nullable()->unique();
            $table->enum('gender', ['male', 'female']);
            $table->date('birth_date');
            $table->enum('relation', [
                'head', 'spouse', 'son', 'daughter', 'father', 'mother', 'sibling', 'other',
            ]);
            $table->boolean('is_head')->default(false); // "رب الأسرة"; one per family enforced in app
            // Health data: encrypted and separated from pregnancy (FR-12)
            $table->text('illness')->nullable();
            $table->boolean('is_pregnant')->default(false);
            $table->boolean('is_vulnerable')->default(false);  // FR-12 flag
            $table->foreignId('health_followup_user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->enum('health_followup_status', ['none', 'pending', 'followed', 'closed'])->default('none');
            $table->date('departed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('family_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members_family');
    }
};
