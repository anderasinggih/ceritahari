<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 48)->unique();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('description', 255);
            $table->json('default_sections_json');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 48)->unique();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->foreignId('event_type_id')->nullable()->constrained('event_types')->nullOnDelete();
            $table->string('preview_image_path', 255)->nullable();
            $table->string('style_token', 64);
            $table->enum('tier_level', ['basic', 'plus', 'exclusive'])->index();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 48)->unique();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('tagline', 200);
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('active_days')->nullable();
            $table->unsignedInteger('max_guests')->nullable();
            $table->unsignedInteger('max_gallery_photos')->default(0);
            $table->boolean('allow_custom_music')->default(false);
            $table->boolean('allow_rsvp')->default(true);
            $table->boolean('allow_digital_gift')->default(true);
            $table->boolean('allow_qr_checkin')->default(false);
            $table->boolean('remove_branding')->default(false);
            $table->json('allowed_theme_tiers_json');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code', 48)->unique();
            $table->string('name', 120);
            $table->string('description', 255)->nullable();
            $table->enum('discount_type', ['percent', 'fixed']);
            $table->unsignedBigInteger('discount_value');
            $table->unsignedBigInteger('max_discount_amount')->nullable();
            $table->unsignedBigInteger('min_order_amount')->default(0);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('promo_packages', function (Blueprint $table) {
            $table->foreignId('promo_id')->constrained('promos')->cascadeOnDelete();
            $table->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $table->primary(['promo_id', 'package_id']);
        });

        Schema::create('music_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 140);
            $table->string('artist', 120);
            $table->string('category', 60)->index();
            $table->string('file_path', 255);
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('music_tracks');
        Schema::dropIfExists('promo_packages');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('themes');
        Schema::dropIfExists('event_types');
    }
};
