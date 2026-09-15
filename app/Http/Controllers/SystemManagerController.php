<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SystemManagerController extends Controller
{
    /**
     * Show the System Manager Dashboard
     */
    public function index()
    {
        $siteSettings = DB::table('site_settings')->first();
        $apiSettings = DB::table('api_settings')->first();
        
        return view('admin.system.manager', compact('siteSettings', 'apiSettings'));
    }

    /**
     * Update SEO & Website settings
     */
    public function updateSeo(Request $request)
    {
        $request->validate([
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
        ]);

        DB::table('site_settings')->updateOrInsert(
            ['id' => 1],
            [
                'seo_title' => $request->seo_title,
                'seo_description' => $request->seo_description,
                'updated_at' => now(),
            ]
        );

        return back()->with('success', 'SEO Settings updated successfully.');
    }

    /**
     * Update Logo & Favicon
     */
    public function updateMedia(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,gif|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
        ]);

        $updates = [];

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoName = 'logo.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('images'), $logoName);
            $updates['logo_url'] = '/images/' . $logoName;
        }

        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            $faviconName = 'favicon.' . $favicon->getClientOriginalExtension();
            $favicon->move(public_path('images'), $faviconName);
            $updates['favicon_url'] = '/images/' . $faviconName;
        }

        if (!empty($updates)) {
            $updates['updated_at'] = now();
            DB::table('site_settings')->updateOrInsert(['id' => 1], $updates);
        }

        return back()->with('success', 'Media assets updated successfully.');
    }

    /**
     * Update SMTP settings
     */
    public function updateSmtp(Request $request)
    {
        $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|string|max:10',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string|max:255',
            'smtp_encryption' => 'nullable|in:tls,ssl',
        ]);

        DB::table('api_settings')->updateOrInsert(
            ['id' => 1],
            [
                'smtp_host' => $request->smtp_host,
                'smtp_port' => $request->smtp_port,
                'smtp_username' => $request->smtp_username,
                'smtp_password' => $request->smtp_password,
                'smtp_encryption' => $request->smtp_encryption,
                'updated_at' => now(),
            ]
        );

        return back()->with('success', 'SMTP settings updated successfully.');
    }

    /**
     * Update Global Telegram Bot token
     */
    public function updateTelegram(Request $request)
    {
        $request->validate([
            'telegram_bot_token' => 'required|string|max:255',
        ]);

        DB::table('api_settings')->updateOrInsert(
            ['id' => 1],
            [
                'telegram_bot_token' => $request->telegram_bot_token,
                'updated_at' => now(),
            ]
        );

        return back()->with('success', 'Telegram Bot Token updated successfully.');
    }
}
