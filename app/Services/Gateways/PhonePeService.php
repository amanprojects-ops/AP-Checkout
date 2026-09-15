<?php

namespace App\Services\Gateways;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PhonePeService
{
    public function createPayment(Order $order, User $user, array $params): array
    {
        // Fetch PhonePe token for this user
        $token = DB::table('phonepe_tokens')
            ->where('user_id', $user->id)
            ->where('status', 'Active')
            ->first();

        if (! $token) {
            throw new \RuntimeException('PhonePe account not connected or inactive.');
        }

        // Build PhonePe UPI collect request
        $payload = [
            'merchantId'            => $token->userId,
            'merchantTransactionId' => $order->order_id,
            'amount'                => (int)($order->amount * 100), // in paise
            'merchantUserId'        => $user->instance_id,
            'callbackUrl'           => route('callback.phonepe'),
            'mobileNumber'          => $order->customer_mobile,
            'paymentInstrument'     => [
                'type'              => 'UPI_COLLECT',
                'vpa'               => $token->userId, // Merchant VPA
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token->token,
                'Content-Type'  => 'application/json',
            ])->post('https://api.phonepe.com/apis/hermes/pg/v1/pay', $payload);

            $result = $response->json();

            if ($result['success'] ?? false) {
                $order->update([
                    'upi_id'     => $token->userId ?? null,
                    'upiLink'    => $result['data']['instrumentResponse']['redirectInfo']['url'] ?? null,
                    'gateway_txn'=> $result['data']['merchantTransactionId'] ?? null,
                ]);

                return [
                    'status'   => true,
                    'message'  => 'Payment request sent.',
                    'order_id' => $order->order_id,
                    'upiLink'  => $result['data']['instrumentResponse']['redirectInfo']['url'] ?? null,
                ];
            }

            throw new \RuntimeException($result['message'] ?? 'PhonePe payment failed.');

        } catch (\Exception $e) {
            Log::error('PhonePe payment error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verify payment status from PhonePe
     */
    public function checkStatus(string $merchantTransactionId, string $merchantId, string $token): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->get("https://api.phonepe.com/apis/hermes/pg/v1/status/{$merchantId}/{$merchantTransactionId}");

        return $response->json();
    }
}
