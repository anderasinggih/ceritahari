<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('event_type_id')->constrained('event_types')->restrictOnDelete();
            $table->foreignId('theme_id')->constrained('themes')->restrictOnDelete();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->foreignId('music_track_id')->nullable()->constrained('music_tracks')->nullOnDelete();
            $table->string('slug', 120)->unique();
            $table->string('title', 160);
            $table->date('event_date')->nullable()->index();
            $table->string('timezone', 40)->default('Asia/Jakarta');
            $table->enum('status', ['draft', 'pending_payment', 'active', 'expired', 'suspended'])->default('draft')->index();
            $table->string('cover_image_path', 255)->nullable();
            $table->string('custom_music_path', 255)->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('invitation_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('section_key', 48);
            $table->string('title', 140);
            $table->json('content_json');
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['invitation_id', 'section_key']);
            $table->index(['invitation_id', 'sort_order']);
        });

        Schema::create('invitation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('name', 120);
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('venue_name', 160);
            $table->text('venue_address');
            $table->string('map_url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'sort_order']);
        });

        Schema::create('invitation_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->string('image_path', 255);
            $table->string('caption', 160)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'sort_order']);
        });

        Schema::create('invitation_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained('invitations')->cascadeOnDelete();
            $table->enum('type', ['bank', 'ewallet', 'address']);
            $table->string('provider_name', 100);
            $table->string('account_number', 160);
            $table->string('account_holder', 140);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['invitation_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_gifts');
        Schema::dropIfExists('invitation_galleries');
        Schema::dropIfExists('invitation_events');
        Schema::dropIfExists('invitation_sections');
        Schema::dropIfExists('invitations');
    }
};
