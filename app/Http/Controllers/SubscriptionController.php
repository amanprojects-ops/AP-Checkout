<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Show Subscription Management (Dashboard)
     */
    public function index()
    {
        $user = auth()->user();
        return view('subscription.index', compact('user'));
    }

    /**
     * Process subscription renewal (Mock)
     */
    public function renew(Request $request)
    {
        $request->validate([
            'plan' => 'required|in:monthly,yearly',
        ]);

        $user = auth()->user();
        
        $days = $request->plan === 'yearly' ? 365 : 30;
        
        // If already has expiry in future, add to it, else add to now
        if ($user->expiry && $user->expiry->isFuture()) {
            $newExpiry = $user->expiry->addDays($days);
        } else {
            $newExpiry = now()->addDays($days);
        }

        $user->update(['expiry' => $newExpiry]);

        return back()->with('success', "Subscription renewed successfully for {$days} days!");
    }
}
