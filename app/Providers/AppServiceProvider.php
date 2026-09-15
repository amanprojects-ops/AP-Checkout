<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('api_settings')) {
                $settings = \Illuminate\Support\Facades\DB::table('api_settings')->first();
                
                if ($settings && $settings->smtp_host) {
                    config([
                        'mail.mailers.smtp.host'       => $settings->smtp_host,
                        'mail.mailers.smtp.port'       => $settings->smtp_port,
                        'mail.mailers.smtp.username'   => $settings->smtp_username,
                        'mail.mailers.smtp.password'   => $settings->smtp_password,
                        'mail.mailers.smtp.encryption' => $settings->smtp_encryption,
                        'mail.from.address'            => $settings->sender_email ?: config('mail.from.address'),
                        'mail.from.name'               => \Illuminate\Support\Facades\DB::table('site_settings')->value('brand_name') ?: config('mail.from.name'),
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Ignore during initial installation or migration when tables don't exist yet
        }
    }
}
