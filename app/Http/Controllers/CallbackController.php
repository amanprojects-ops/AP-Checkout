<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CallbackController extends Controller
{
    /**
     * Helper to process the final status update for an order
     */
    private function processCallback($orderId, $status, $utr = null, $gatewayTxn = null)
    {
        $order = Order::where('order_id', $orderId)->first();
        if (!$order) {
            Log::warning("Callback received for unknown order: {$orderId}");
            return response()->json(['status' => false, 'message' => 'Order not found']);
        }

        if ($order->status === 'SUCCESS') {
            return response()->json(['status' => true, 'message' => 'Order already processed']);
        }

        $order->update([
            'status'      => $status,
            'utr'         => $utr ?? $order->utr,
            'gateway_txn' => $gatewayTxn ?? $order->gateway_txn,
        ]);

        if ($status === 'SUCCESS') {
            User::where('id', $order->user_id)->increment('wallet_balance', $order->amount);
        }

        // Send callback to merchant's webhook if configured
        $this->notifyMerchant($order);

        return response()->json(['status' => true]);
    }

    /**
     * Send webhook to merchant's server
     */
    private function notifyMerchant(Order $order)
    {
        $user = User::find($order->user_id);
        
        // If merchant hasn't provided a callback URL, we try to use redirect_url
        // (In a real system, they should configure a specific webhook URL)
        $webhookUrl = $order->redirect_url; 
        
        if ($webhookUrl) {
            try {
                Http::timeout(5)->post($webhookUrl, [
                    'order_id'       => $order->order_id,
                    'status'         => $order->status,
                    'amount'         => $order->amount,
                    'utr'            => $order->utr,
                    'gateway_txn_id' => $order->gateway_txn,
                    'remark1'        => $order->remark1,
                    'remark2'        => $order->remark2,
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to notify merchant for order {$order->order_id}: " . $e->getMessage());
                // In a robust system, this is where you'd enqueue this in a CallbackRetry table/queue
            }
        }
    }

    // -------------------------------------------------------------------------
    // PhonePe Callback
    // -------------------------------------------------------------------------
    public function phonePe(Request $request)
    {
        Log::info('PhonePe Callback: ', $request->all());
        
        // Example handling logic (needs to match actual PhonePe API payload)
        // Usually PhonePe sends a base64 encoded response
        $payload = $request->input('response');
        if ($payload) {
            $data = json_decode(base64_decode($payload), true);
            if (isset($data['data']['merchantTransactionId'])) {
                $status = ($data['code'] === 'PAYMENT_SUCCESS') ? 'SUCCESS' : 'FAILURE';
                $utr = $data['data']['providerReferenceId'] ?? null;
                $gatewayTxn = $data['data']['transactionId'] ?? null;
                
                return $this->processCallback($data['data']['merchantTransactionId'], $status, $utr, $gatewayTxn);
            }
        }

        return response()->json(['status' => false]);
    }

    // -------------------------------------------------------------------------
    // BharatPe Callback
    // -------------------------------------------------------------------------
    public function bharatPe(Request $request)
    {
        Log::info('BharatPe Callback: ', $request->all());
        // Implement verification
        return response()->json(['status' => true]);
    }

    // -------------------------------------------------------------------------
    // Google Pay Callback
    // -------------------------------------------------------------------------
    public function googlePay(Request $request)
    {
        Log::info('Google Pay Callback: ', $request->all());
        // Implement verification
        return response()->json(['status' => true]);
    }

    // -------------------------------------------------------------------------
    // Paytm Callback
    // -------------------------------------------------------------------------
    public function paytm(Request $request)
    {
        Log::info('Paytm Callback: ', $request->all());
        
        $orderId = $request->input('ORDERID');
        $status = $request->input('STATUS'); // TXN_SUCCESS
        
        if ($orderId && $status) {
            $finalStatus = ($status === 'TXN_SUCCESS') ? 'SUCCESS' : 'FAILURE';
            $gatewayTxn = $request->input('TXNID');
            $utr = $request->input('BANKTXNID');
            
            return $this->processCallback($orderId, $finalStatus, $utr, $gatewayTxn);
        }

        return response()->json(['status' => false]);
    }

    // -------------------------------------------------------------------------
    // HDFC Callback
    // -------------------------------------------------------------------------
    public function hdfc(Request $request)
    {
        Log::info('HDFC Callback: ', $request->all());
        return response()->json(['status' => true]);
    }

    // -------------------------------------------------------------------------
    // SBI Callback
    // -------------------------------------------------------------------------
    public function sbi(Request $request)
    {
        Log::info('SBI Callback: ', $request->all());
        return response()->json(['status' => true]);
    }

    // -------------------------------------------------------------------------
    // Mobikwik Callback
    // -------------------------------------------------------------------------
    public function mobikwik(Request $request)
    {
        Log::info('Mobikwik Callback: ', $request->all());
        return response()->json(['status' => true]);
    }

    // -------------------------------------------------------------------------
    // Freecharge Callback
    // -------------------------------------------------------------------------
    public function freecharge(Request $request)
    {
        Log::info('Freecharge Callback: ', $request->all());
        return response()->json(['status' => true]);
    }
}
