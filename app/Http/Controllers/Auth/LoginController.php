<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $siteSettings = \DB::table('site_settings')->first();
        return view('auth.login', compact('siteSettings'));
    }

    /**
     * Step 1: Validate credentials → send OTP if is_otp=YES
     */
    public function login(Request $request)
    {
        $request->validate([
            'mobile'   => 'required|string',
            'password' => 'required|string',
        ]);

        // Find user — uses Eloquent (no SQL injection)
        $user = User::where('mobile', $request->mobile)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid mobile number or password.')->withInput();
        }

        if ($user->isAccountBanned()) {
            return back()->with('error', 'Your account has been suspended. Contact support.');
        }

        // Check subscription expiry
        if ($user->expiry && now()->greaterThan($user->expiry)) {
            return back()->with('error', 'Your subscription has expired. Please renew.');
        }

        // If OTP is enabled for this user → send OTP first
        if ($user->is_otp === 'YES') {
            $otp = (string) random_int(100000, 999999);
            $user->update([
                'otp'        => $otp,
                'otp_expiry' => now()->addMinutes(5),
            ]);

            // Store mobile in session for OTP verification step
            Session::put('otp_mobile', $request->mobile);

            // Send OTP via configured channels
            $this->sendOtp($user, $otp);

            return redirect()->route('otp.verify.form')
                ->with('info', 'OTP sent to your registered mobile/email.');
        }

        // Direct login without OTP
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Show OTP verification form
     */
    public function showOtpForm()
    {
        if (! Session::has('otp_mobile')) {
            return redirect()->route('login');
        }
        $siteSettings = \DB::table('site_settings')->first();
        return view('auth.otp', compact('siteSettings'));
    }

    /**
     * Step 2: Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $mobile = Session::get('otp_mobile');
        if (! $mobile) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $user = User::where('mobile', $mobile)->first();

        if (! $user || $user->otp !== $request->otp || $user->isOtpExpired()) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        // Clear OTP after successful verification
        $user->update(['otp' => null, 'otp_expiry' => null]);
        Session::forget('otp_mobile');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    /**
     * Send OTP via WhatsApp + Email based on user settings
     */
    private function sendOtp(User $user, string $otp): void
    {
        $apiSettings = \DB::table('api_settings')->first();
        if (! $apiSettings) return;

        $message = "Your OTP code is: {$otp}. It is valid for 5 minutes.";

        // Send via WhatsApp if enabled
        if ($user->whatsapp_alert === 'YES' && $apiSettings->whatsapp_api_url) {
            $this->sendWhatsAppOtp($user->mobile, $otp, $apiSettings);
        }

        // Send via Email if enabled
        if ($user->email_alert === 'YES' && $user->email) {
            $this->sendEmailOtp($user->email, $otp, $apiSettings->sender_email ?? '');
        }
    }

    private function sendWhatsAppOtp(string $mobile, string $otp, object $apiSettings): void
    {
        try {
            $message = urlencode("Your OTP code is: {$otp}. It is valid for 5 minutes.");
            $mobileFormatted = '91' . ltrim($mobile, '0');
            $url = "https://{$apiSettings->whatsapp_api_url}/send?apikey={$apiSettings->api_key}"
                 . "&mobile={$mobileFormatted}&msg={$message}&sender={$apiSettings->sender_id}";
            @file_get_contents($url);
        } catch (\Exception $e) {
            \Log::warning('WhatsApp OTP send failed: ' . $e->getMessage());
        }
    }

    private function sendEmailOtp(string $email, string $otp, string $senderEmail): void
    {
        try {
            $subject = 'Your OTP Code';
            $message = "Your OTP code is: <strong>{$otp}</strong>. It is valid for 5 minutes.";
            $headers = "From: {$senderEmail}\r\nContent-Type: text/html; charset=UTF-8\r\n";
            mail($email, $subject, $message, $headers);
        } catch (\Exception $e) {
            \Log::warning('Email OTP send failed: ' . $e->getMessage());
        }
    }
}
