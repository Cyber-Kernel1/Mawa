<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Append-only log (FR-30 / BR-09). Only the deletion path may update it, and that is enforced by a trigger later.
return new class extends Migration {
    public function up(): void
    {
        Schema::create('logs_family', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')->constrained('shelters')->restrictOnDelete(); // event shelter; requesting shelter for transfers
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete(); // NULL when a scheduled task ran
            $table->foreignId('family_id')->nullable()->constrained('families')->nullOnDelete();
            $table->foreignId('family_member_id')->nullable()->constrained('members_family')->nullOnDelete();
            $table->foreignId('parent_log_id')->nullable()->constrained('logs_family')->nullOnDelete();
            $table->foreignId('old_shelter_id')->nullable()->constrained('shelters')->nullOnDelete(); // transfers only

            $table->enum('event_type', [
                'registered', 'departure_recorded',
                'notice_sent', 'notice_result',
                'objection_raised', 'objection_resolved',
                'transfer_requested', 'transfer_escalated', 'transfer_accepted',
                'transfer_rejected', 'transfer_closed',
                'logical_deleted', 'restored', 'final_deleted',
            ]);
            $table->enum('channel', ['sms', 'phone_call', 'in_person'])->nullable();
            $table->enum('result', ['confirmed', 'objection', 'no_answer'])->nullable();
            $table->enum('transfer_scope', ['full', 'partial'])->nullable();
            $table->json('member_ids')->nullable();                 // transfer: IDs of moving members
            $table->enum('transfer_status', ['pending', 'escalated', 'accepted', 'rejected', 'closed'])->nullable();
            $table->string('internal_reason', 255)->nullable();     // internal only, never shown to requesting shelter
            $table->enum('deletion_scope', ['family', 'members'])->nullable();
            $table->enum('deletion_basis', ['notice_confirmed', 'manager_approved_after_attempt', 'wrong_entry'])->nullable();
            $table->string('reason', 255)->nullable();
            $table->timestamp('deadline_at')->nullable();           // 48h escalation / 7-day deadline
            $table->timestamp('occurred_at')->useCurrent();
            $table->timestamp('created_at')->useCurrent();          // no updated_at: append-only

            $table->index(['shelter_id', 'event_type']);
            $table->index(['family_id', 'occurred_at']);
            $table->index(['old_shelter_id', 'transfer_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs_family');
    }
};
