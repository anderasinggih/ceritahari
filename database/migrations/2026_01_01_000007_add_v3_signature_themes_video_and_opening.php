<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('layout_style', 32)->default('editorial')->after('style_token');
            $table->string('opening_variant', 32)->default('envelope')->after('layout_style');
            $table->string('overlay_variant', 32)->default('none')->after('opening_variant');
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->boolean('allow_cover_video')->default(false)->after('allow_custom_music');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->string('cover_video_path', 255)->nullable()->after('cover_image_path');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn('cover_video_path');
        });

        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn('allow_cover_video');
        });

        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn(['layout_style', 'opening_variant', 'overlay_variant']);
        });
    }
};
