<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\PaymentRouterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function __construct(private PaymentRouterService $router) {}

    /**
     * POST /api/payment/create-order
     * Fixes: SQL injection in payment/create_order.php
     */
    public function create(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_token'      => 'required|string|exists:users,user_token',
            'customer_mobile' => 'required|digits:10',
            'amount'          => 'required|numeric|min:1|max:100000',
            'order_id'        => 'required|string|max:100|unique:orders,order_id',
            'redirect_url'    => 'required|url',
            'route'           => 'required|in:phonePe,bharatPe,googlePay,paytm,hdfc,sbi,mobikwik,freecharge',
            'remark1'         => 'nullable|string|max:255',
            'remark2'         => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Fetch user via Eloquent (no SQL injection)
        $user = User::where('user_token', $request->user_token)->firstOrFail();

        // Check account status
        if ($user->isAccountBanned()) {
            return response()->json(['status' => false, 'message' => 'Account suspended.'], 403);
        }

        // Check subscription
        if ($user->expiry && now()->greaterThan($user->expiry)) {
            return response()->json(['status' => false, 'message' => 'Subscription expired.'], 403);
        }

        // Create order record first
        $order = Order::create([
            'order_id'        => $request->order_id,
            'user_token'      => $request->user_token,
            'user_id'         => $user->id,
            'status'          => 'PENDING',
            'amount'          => $request->amount,
            'customer_mobile' => $request->customer_mobile,
            'redirect_url'    => $request->redirect_url,
            'remark1'         => $request->remark1 ?? '',
            'remark2'         => $request->remark2 ?? '',
            'method'          => $request->route,
            'user_mode'       => '2',
            'create_date'     => now(),
        ]);

        // Route to appropriate gateway
        try {
            $result = $this->router->route($request->route, $order, $user, $request->all());
            return response()->json($result);
        } catch (\Exception $e) {
            $order->update(['status' => 'FAILURE']);
            \Log::error('Order creation failed: ' . $e->getMessage(), ['order_id' => $order->order_id]);
            return response()->json([
                'status'  => false,
                'message' => 'Payment gateway error. Please try again.',
            ], 500);
        }
    }

    /**
     * POST /api/payment/check-order
     */
    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'order_id'   => 'required|string',
            'user_token' => 'required|string',
        ]);

        $order = Order::where('order_id', $request->order_id)
            ->where('user_token', $request->user_token)
            ->first();

        if (! $order) {
            return response()->json(['status' => false, 'message' => 'Order not found.'], 404);
        }

        return response()->json([
            'status'   => true,
            'order_id' => $order->order_id,
            'payment_status' => $order->status,
            'amount'   => $order->amount,
            'utr'      => $order->utr,
            'method'   => $order->method,
        ]);
    }

    /**
     * POST /api/payment/status
     */
    public function status(Request $request): JsonResponse
    {
        $request->validate([
            'order_id'   => 'required|string',
            'user_token' => 'required|string',
        ]);

        $order = Order::where('order_id', $request->order_id)
            ->where('user_token', $request->user_token)
            ->first();

        if (! $order) {
            return response()->json(['status' => false, 'message' => 'Order not found.'], 404);
        }

        return response()->json([
            'status'          => true,
            'payment_status'  => $order->status,
            'order_id'        => $order->order_id,
            'amount'          => $order->amount,
            'utr'             => $order->utr,
            'gateway_txn'     => $order->gateway_txn,
            'transaction_id'  => $order->byteTransactionId,
            'method'          => $order->method,
            'created_at'      => $order->create_date?->toDateTimeString(),
        ]);
    }
}
