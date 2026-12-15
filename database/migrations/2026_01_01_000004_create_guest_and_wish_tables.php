<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('name', 140);
            $table->string('slug_token', 140);
            $table->string('phone', 20)->nullable();
            $table->string('group_label', 80)->nullable();
            $table->unsignedTinyInteger('quota')->default(1);
            $table->enum('rsvp_status', ['pending', 'attending', 'declined'])->default('pending')->index();
            $table->unsignedTinyInteger('attending_count')->default(0);
            $table->timestamp('rsvp_at')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->string('checkin_token', 64)->unique();
            $table->timestamps();

            $table->unique(['invitation_id', 'slug_token']);
            $table->index(['invitation_id', 'rsvp_status']);
        });

        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained('guests')->nullOnDelete();
            $table->string('sender_name', 120);
            $table->text('message');
            $table->boolean('is_approved')->default(true)->index();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['invitation_id', 'is_approved', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
        Schema::dropIfExists('guests');
    }
};
