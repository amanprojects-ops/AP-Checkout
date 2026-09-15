<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('seo_title')->nullable()->after('brand_name');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('favicon_url')->nullable()->after('logo_url');
        });

        Schema::table('api_settings', function (Blueprint $table) {
            $table->string('smtp_host')->nullable()->after('sender_email');
            $table->string('smtp_port')->nullable()->after('smtp_host');
            $table->string('smtp_username')->nullable()->after('smtp_port');
            $table->string('smtp_password')->nullable()->after('smtp_username');
            $table->string('smtp_encryption')->nullable()->after('smtp_password');
            $table->string('telegram_bot_token')->nullable()->after('smtp_encryption');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('telegram_chat_id')->nullable()->after('user_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['seo_title', 'seo_description', 'favicon_url']);
        });

        Schema::table('api_settings', function (Blueprint $table) {
            $table->dropColumn(['smtp_host', 'smtp_port', 'smtp_username', 'smtp_password', 'smtp_encryption', 'telegram_bot_token']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('telegram_chat_id');
        });
    }
};
