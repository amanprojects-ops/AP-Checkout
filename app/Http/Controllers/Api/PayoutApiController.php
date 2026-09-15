<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayoutApiController extends Controller
{
    /**
     * POST /api/v1/payout/upi
     * UPI Payout via configured gateway
     */
    public function upiPayout(Request $request): JsonResponse
    {
        $request->validate([
            'user_token'  => 'required|string|exists:users,user_token',
            'upi_id'      => 'required|string|max:100',
            'amount'      => 'required|numeric|min:1|max:500000',
            'name'        => 'required|string|max:100',
            'payout_id'   => 'required|string|max:100',
            'remark'      => 'nullable|string|max:255',
        ]);

        $user = User::where('user_token', $request->user_token)->firstOrFail();

        if ($user->isAccountBanned()) {
            return response()->json(['status' => false, 'message' => 'Account suspended.'], 403);
        }

        // Store payout request log
        $payoutId = $request->payout_id ?? ('P' . strtoupper(bin2hex(random_bytes(5))) . time());

        Log::info('UPI Payout requested', [
            'user_id'   => $user->id,
            'upi_id'    => $request->upi_id,
            'amount'    => $request->amount,
            'payout_id' => $payoutId,
        ]);

        // TODO: Integrate with actual payout gateway (ByteVIP/HDFC)
        return response()->json([
            'status'     => true,
            'message'    => 'UPI payout request submitted.',
            'payout_id'  => $payoutId,
            'amount'     => $request->amount,
            'upi_id'     => $request->upi_id,
        ]);
    }

    /**
     * POST /api/v1/payout/bank
     * Bank Payout (NEFT/IMPS)
     */
    public function bankPayout(Request $request): JsonResponse
    {
        $request->validate([
            'user_token'    => 'required|string|exists:users,user_token',
            'account_no'    => 'required|string|max:20',
            'ifsc'          => 'required|string|size:11',
            'name'          => 'required|string|max:100',
            'amount'        => 'required|numeric|min:1|max:500000',
            'payout_id'     => 'required|string|max:100',
            'transfer_mode' => 'required|in:NEFT,IMPS,RTGS',
        ]);

        $user = User::where('user_token', $request->user_token)->firstOrFail();

        if ($user->isAccountBanned()) {
            return response()->json(['status' => false, 'message' => 'Account suspended.'], 403);
        }

        $payoutId = $request->payout_id ?? ('B' . strtoupper(bin2hex(random_bytes(5))) . time());

        Log::info('Bank Payout requested', [
            'user_id'    => $user->id,
            'account_no' => substr($request->account_no, 0, 4) . '****', // Masked
            'amount'     => $request->amount,
        ]);

        return response()->json([
            'status'     => true,
            'message'    => 'Bank payout request submitted.',
            'payout_id'  => $payoutId,
            'amount'     => $request->amount,
        ]);
    }

    /**
     * POST /api/v1/payout/status
     */
    public function status(Request $request): JsonResponse
    {
        $request->validate([
            'user_token' => 'required|string',
            'payout_id'  => 'required|string',
        ]);

        // TODO: Check actual payout status from gateway
        return response()->json([
            'status'    => true,
            'payout_id' => $request->payout_id,
            'payout_status' => 'PENDING',
            'message'   => 'Status check processed.',
        ]);
    }
}
