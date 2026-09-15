<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GatewayController extends Controller
{
    /**
     * Show API details page
     */
    public function apiDetails()
    {
        $user = auth()->user();
        return view('gateway.api-details', compact('user'));
    }

    /**
     * Common method to view Gateway OTP forms
     */
    private function gatewayForm($gatewayName, $gatewayKey)
    {
        $user = auth()->user();
        $isConnected = $user->{$gatewayKey . '_connected'} === 'Yes';
        
        return view('gateway.form', compact('user', 'gatewayName', 'gatewayKey', 'isConnected'));
    }

    // -------------------------------------------------------------------------
    // PhonePe
    // -------------------------------------------------------------------------
    public function phonePeForm() { return $this->gatewayForm('PhonePe', 'phonepe'); }

    public function phonePeSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        
        // TODO: Integrate actual PhonePe OTP API
        Log::info("PhonePe OTP sent to {$request->mobile}");
        
        return back()->with([
            'otp_sent' => true,
            'mobile'   => $request->mobile,
            'success'  => 'OTP sent successfully!'
        ]);
    }

    public function phonePeVerify(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp'    => 'required|digits:5', // PhonePe typically uses 5 digits
        ]);

        $user = auth()->user();
        // TODO: Verify via actual PhonePe API
        $user->update(['phonepe_connected' => 'Yes']);

        return redirect()->route('dashboard')->with('success', 'PhonePe connected successfully!');
    }

    // -------------------------------------------------------------------------
    // BharatPe
    // -------------------------------------------------------------------------
    public function bharatPeForm() { return $this->gatewayForm('BharatPe', 'bharatpe'); }

    public function bharatPeSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        Log::info("BharatPe OTP sent to {$request->mobile}");
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function bharatPeVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['bharatpe_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'BharatPe connected successfully!');
    }

    // -------------------------------------------------------------------------
    // Google Pay
    // -------------------------------------------------------------------------
    public function googlePayForm() { return $this->gatewayForm('Google Pay', 'googlepay'); }

    public function googlePaySendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        Log::info("Google Pay OTP sent to {$request->mobile}");
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function googlePayVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['googlepay_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'Google Pay connected successfully!');
    }

    // -------------------------------------------------------------------------
    // Paytm
    // -------------------------------------------------------------------------
    public function paytmForm() { return $this->gatewayForm('Paytm', 'paytm'); }

    public function paytmSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        Log::info("Paytm OTP sent to {$request->mobile}");
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function paytmVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['paytm_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'Paytm connected successfully!');
    }

    // -------------------------------------------------------------------------
    // HDFC
    // -------------------------------------------------------------------------
    public function hdfcForm() { return $this->gatewayForm('HDFC Bank', 'hdfc'); }

    public function hdfcSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        Log::info("HDFC OTP sent to {$request->mobile}");
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function hdfcVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['hdfc_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'HDFC connected successfully!');
    }

    // -------------------------------------------------------------------------
    // SBI
    // -------------------------------------------------------------------------
    public function sbiForm() { return $this->gatewayForm('SBI', 'sbi'); }

    public function sbiSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        auth()->user()->update(['sbi_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'SBI connected successfully!');
    }

    // -------------------------------------------------------------------------
    // Mobikwik
    // -------------------------------------------------------------------------
    public function mobikwikForm() { return $this->gatewayForm('Mobikwik', 'mobikwik'); }

    public function mobikwikSendOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function mobikwikVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['mobikwik_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'Mobikwik connected successfully!');
    }

    // -------------------------------------------------------------------------
    // Freecharge
    // -------------------------------------------------------------------------
    public function freechargeForm() { return $this->gatewayForm('Freecharge', 'freecharge'); }

    public function freechargeOtp(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10']);
        return back()->with(['otp_sent' => true, 'mobile' => $request->mobile, 'success' => 'OTP sent successfully!']);
    }

    public function freechargeVerify(Request $request)
    {
        $request->validate(['mobile' => 'required|digits:10', 'otp' => 'required|digits:6']);
        auth()->user()->update(['freecharge_connected' => 'Yes']);
        return redirect()->route('dashboard')->with('success', 'Freecharge connected successfully!');
    }
}
