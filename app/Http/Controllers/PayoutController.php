<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PayoutController extends Controller
{
    /**
     * Show UPI Payout Form
     */
    public function upiForm()
    {
        return view('payout.upi');
    }

    /**
     * Process UPI Payout from Web
     */
    public function processUpi(Request $request)
    {
        $request->validate([
            'upi_id' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1|max:500000',
            'name'   => 'required|string|max:100',
            'remark' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();

        // Internally call the API logic
        // This keeps the logic centralized in PayoutApiController or a Service
        
        $payoutId = 'P' . strtoupper(Str::random(10));
        
        // Mock successful payout
        return redirect()->route('payout.upi.form')->with('success', "UPI Payout of ₹{$request->amount} to {$request->upi_id} initiated successfully. Payout ID: {$payoutId}");
    }

    /**
     * Show Bank Payout Form
     */
    public function bankForm()
    {
        return view('payout.bank');
    }

    /**
     * Process Bank Payout from Web
     */
    public function processBank(Request $request)
    {
        $request->validate([
            'account_no'    => 'required|string|max:20',
            'ifsc'          => 'required|string|size:11',
            'name'          => 'required|string|max:100',
            'amount'        => 'required|numeric|min:1|max:500000',
            'transfer_mode' => 'required|in:NEFT,IMPS,RTGS',
        ]);

        $user = auth()->user();

        $payoutId = 'B' . strtoupper(Str::random(10));
        
        // Mock successful payout
        return redirect()->route('payout.bank.form')->with('success', "Bank Payout of ₹{$request->amount} via {$request->transfer_mode} initiated successfully. Payout ID: {$payoutId}");
    }
}
