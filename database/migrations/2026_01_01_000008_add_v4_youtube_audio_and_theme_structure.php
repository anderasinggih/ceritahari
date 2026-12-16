<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->json('section_order_json')->nullable()->after('overlay_variant');
            $table->string('slide_bg_mode', 32)->default('photo_alternate')->after('section_order_json');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('youtube_music_url', 255)->nullable()->after('custom_music_path');
            $table->unsignedInteger('youtube_music_start_seconds')->default(0)->after('youtube_music_url');
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->boolean('allow_youtube_music')->default(true)->after('allow_custom_music');
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('allow_youtube_music');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['youtube_music_url', 'youtube_music_start_seconds']);
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn(['section_order_json', 'slide_bg_mode']);
        });
    }
};
