<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('ribbon_variant', 32)->default('none')->after('style_token');
            $table->string('cover_layout', 32)->default('full_bleed')->after('ribbon_variant');
            $table->string('card_elevation', 32)->default('soft')->after('cover_layout');
            $table->string('animation_variant', 32)->default('fade_up')->after('card_elevation');
            $table->string('map_style_variant', 32)->default('warm')->after('animation_variant');
            $table->json('default_sections_json')->nullable()->after('map_style_variant');
        });

        Schema::table('invitation_events', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('map_url');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
        });

        DB::statement("ALTER TABLE invitation_gifts MODIFY COLUMN type ENUM('bank', 'ewallet', 'qris', 'address') NOT NULL");

        Schema::table('invitation_gifts', function (Blueprint $table) {
            $table->string('qris_image_path', 255)->nullable()->after('account_holder');
        });

        Schema::table('guests', function (Blueprint $table) {
            $table->string('rsvp_session', 80)->nullable()->after('attending_count');
            $table->string('rsvp_note', 300)->nullable()->after('rsvp_session');
        });

        Schema::create('wish_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wish_id')->constrained('wishes')->cascadeOnDelete();
            $table->string('emoji', 24);
            $table->string('visitor_hash', 64);
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['wish_id', 'emoji', 'visitor_hash']);
            $table->index(['wish_id', 'emoji']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wish_reactions');

        Schema::table('guests', function (Blueprint $table) {
            $table->dropColumn(['rsvp_session', 'rsvp_note']);
        });

        Schema::table('invitation_gifts', function (Blueprint $table) {
            $table->dropColumn('qris_image_path');
        });

        DB::statement("ALTER TABLE invitation_gifts MODIFY COLUMN type ENUM('bank', 'ewallet', 'address') NOT NULL");

        Schema::table('invitation_events', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn([
                'ribbon_variant',
                'cover_layout',
                'card_elevation',
                'animation_variant',
                'map_style_variant',
                'default_sections_json',
            ]);
        });
    }
};
