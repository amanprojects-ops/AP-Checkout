<?php

namespace App\Http\Controllers;

use App\Models\Settlement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettlementController extends Controller
{
    /**
     * User's Settlement Dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $settlements = Settlement::where('userid', $user->id)
            ->orderBy('id', 'desc')
            ->get();
        
        $siteSettings = DB::table('site_settings')->first();
        return view('settlements.index', compact('settlements', 'user', 'siteSettings'));
    }

    /**
     * User requests a settlement
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = User::lockForUpdate()->find(Auth::id());
        $amount = (float) $request->input('amount');

        if ($user->wallet_balance < $amount) {
            return back()->with('error', 'Insufficient wallet balance.');
        }

        DB::transaction(function () use ($user, $amount) {
            // Deduct from wallet
            $user->decrement('wallet_balance', $amount);

            // Create settlement record (Status 0 = Pending)
            Settlement::create([
                'userid' => $user->id,
                'amount' => $amount,
                'status' => 0,
            ]);
        });

        return back()->with('success', 'Settlement requested successfully. It is now pending approval.');
    }

    /**
     * Admin Dashboard for Settlements
     */
    public function adminIndex()
    {
        $settlements = Settlement::with('user')
            ->orderBy('id', 'desc')
            ->get();
        
        $siteSettings = DB::table('site_settings')->first();
        return view('admin.settlements.index', compact('settlements', 'siteSettings'));
    }

    /**
     * Admin updates a settlement (Approve/Reject)
     */
    public function adminUpdate(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:1,2', // 1=Success, 2=Rejected
            'utr_no' => 'nullable|string|max:50',
            'remark' => 'nullable|string|max:255',
        ]);

        $settlement = Settlement::findOrFail($id);
        
        if ($settlement->status !== 0) {
            return back()->with('error', 'Only pending settlements can be updated.');
        }

        DB::transaction(function () use ($request, $settlement) {
            $newStatus = (int) $request->input('status');

            $settlement->update([
                'status' => $newStatus,
                'utr_no' => $request->input('utr_no'),
                'remark' => $request->input('remark'),
            ]);

            // If rejected, refund the amount back to user's wallet
            if ($newStatus === 2) {
                User::where('id', $settlement->userid)->increment('wallet_balance', $settlement->amount);
            }
        });

        return back()->with('success', 'Settlement updated successfully.');
    }
}
