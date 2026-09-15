<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteSettingController extends Controller
{
    /**
     * Show the site settings form (Admin only)
     */
    public function edit()
    {
        $settings = DB::table('site_settings')->first();
        $apiSettings = DB::table('api_settings')->first();
        
        return view('admin.settings.edit', compact('settings', 'apiSettings'));
    }

    /**
     * Update the site settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'brand_name'    => 'required|string|max:255',
            'logo_url'      => 'nullable|string|max:255',
            'support_email' => 'nullable|email|max:255',
            'support_phone' => 'nullable|string|max:20',
            
            // API Settings
            'sender_email'  => 'nullable|email|max:255',
            'sms_api_key'   => 'nullable|string|max:255',
        ]);

        DB::table('site_settings')->updateOrInsert(
            ['id' => 1],
            [
                'brand_name'    => $request->brand_name,
                'logo_url'      => $request->logo_url,
                'support_email' => $request->support_email,
                'support_phone' => $request->support_phone,
                'updated_at'    => now(),
            ]
        );

        DB::table('api_settings')->updateOrInsert(
            ['id' => 1],
            [
                'sender_email' => $request->sender_email,
                'sms_api_key'  => $request->sms_api_key,
                'updated_at'   => now(),
            ]
        );

        return back()->with('success', 'Site settings updated successfully.');
    }
}
