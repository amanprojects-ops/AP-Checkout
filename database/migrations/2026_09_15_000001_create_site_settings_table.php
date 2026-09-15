<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('logo_url');
            $table->string('site_link');
            $table->string('whatsapp_number', 20);
            $table->string('copyright_text');
            $table->timestamps();
        });

        // Insert default data
        DB::table('site_settings')->insert([
            'brand_name'      => 'UPI Gateway',
            'logo_url'        => '/images/logo.png',
            'site_link'       => 'https://yoursite.link/',
            'whatsapp_number' => '9876543210',
            'copyright_text'  => '© UPI Gateway',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
