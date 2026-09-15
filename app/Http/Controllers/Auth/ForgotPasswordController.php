<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        $siteSettings = DB::table('site_settings')->first();
        return view('auth.forgot-password', compact('siteSettings'));
    }

    /**
     * Step 1: Send OTP to mobile/email
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string|exists:users,mobile',
        ], [
            'mobile.exists' => 'No account found with this mobile number.',
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if (! $user) {
            return back()->with('error', 'Account not found.');
        }

        $otp = (string) random_int(100000, 999999);
        $user->update([
            'otp'        => $otp,
            'otp_expiry' => now()->addMinutes(10),
        ]);

        Session::put('reset_mobile', $request->mobile);

        // Send OTP
        $apiSettings = DB::table('api_settings')->first();
        if ($apiSettings && $user->email) {
            $subject = 'Password Reset OTP';
            $message = "Your password reset OTP is: {$otp}. Valid for 10 minutes.";
            $headers = "From: {$apiSettings->sender_email}\r\nContent-Type: text/html; charset=UTF-8\r\n";
            @mail($user->email, $subject, $message, $headers);
        }

        return redirect()->route('forgot.form')
            ->with('info', 'OTP sent to your registered email. Enter it below to reset password.');
    }

    /**
     * Step 2: Verify OTP and reset password
     */
    public function reset(Request $request)
    {
        $request->validate([
            'otp'                  => 'required|digits:6',
            'password'             => 'required|min:8|confirmed',
            'password_confirmation'=> 'required',
        ]);

        $mobile = Session::get('reset_mobile');
        if (! $mobile) {
            return redirect()->route('forgot.form')->with('error', 'Session expired. Please try again.');
        }

        $user = User::where('mobile', $mobile)->first();

        if (! $user || $user->otp !== $request->otp || $user->isOtpExpired()) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        $user->update([
            'password'   => $request->password, // Auto-hashed via $casts
            'otp'        => null,
            'otp_expiry' => null,
        ]);

        Session::forget('reset_mobile');

        return redirect()->route('login')
            ->with('success', 'Password reset successfully! Please login with your new password.');
    }
}
