<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicPageController extends Controller
{
    /**
     * Safely load global site settings for public pages.
     */
    private function getSiteSettings(): ?object
    {
        try {
            if (Schema::hasTable('site_settings')) {
                return DB::table('site_settings')->first();
            }
        } catch (\Throwable) {
            // Allow public routes to render cleanly if database is not initialized yet
        }

        return null;
    }

    /**
     * Render the separate public landing page.
     */
    public function home()
    {
        $siteSettings = $this->getSiteSettings();
        return view('welcome', compact('siteSettings'));
    }

    /**
     * Render the public developer API documentation & integration code page.
     */
    public function docs()
    {
        $siteSettings = $this->getSiteSettings();
        return view('public.docs', compact('siteSettings'));
    }
}
