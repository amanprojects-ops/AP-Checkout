<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Services\Gateways\PhonePeService;
use App\Services\Gateways\BharatPeService;
use App\Services\Gateways\GooglePayService;
use App\Services\Gateways\PaytmService;
use App\Services\Gateways\HdfcService;
use App\Services\Gateways\SbiService;
use App\Services\Gateways\MobikwikService;
use App\Services\Gateways\FreechargeService;
use App\Services\Gateways\ByteVipService;

class PaymentRouterService
{
    private array $gatewayMap;

    public function __construct(
        private PhonePeService    $phonePe,
        private BharatPeService   $bharatPe,
        private GooglePayService  $googlePay,
        private PaytmService      $paytm,
        private HdfcService       $hdfc,
        private SbiService        $sbi,
        private MobikwikService   $mobikwik,
        private FreechargeService $freecharge,
        private ByteVipService    $byteVip,
    ) {
        $this->gatewayMap = [
            'phonePe'    => $this->phonePe,
            'bharatPe'   => $this->bharatPe,
            'googlePay'  => $this->googlePay,
            'paytm'      => $this->paytm,
            'hdfc'       => $this->hdfc,
            'sbi'        => $this->sbi,
            'mobikwik'   => $this->mobikwik,
            'freecharge' => $this->freecharge,
            'byteVip'    => $this->byteVip,
        ];
    }

    /**
     * Route payment to appropriate gateway service
     */
    public function route(string $gateway, Order $order, User $user, array $params): array
    {
        if (! isset($this->gatewayMap[$gateway])) {
            throw new \InvalidArgumentException("Gateway '{$gateway}' not supported.");
        }

        // Check if this gateway is connected for the user
        $connectedField = strtolower($gateway) . '_connected';
        if (isset($user->$connectedField) && $user->$connectedField === 'No') {
            throw new \RuntimeException("Gateway '{$gateway}' is not connected for this account.");
        }

        $service = $this->gatewayMap[$gateway];
        return $service->createPayment($order, $user, $params);
    }

    /**
     * Get list of active gateways for a user
     */
    public function getActiveGateways(User $user): array
    {
        $gateways = [];
        $gatewayFields = [
            'phonePe'    => 'phonepe_connected',
            'bharatPe'   => 'bharatpe_connected',
            'googlePay'  => 'googlepay_connected',
            'paytm'      => 'paytm_connected',
            'hdfc'       => 'hdfc_connected',
            'sbi'        => 'sbi_connected',
            'mobikwik'   => 'mobikwik_connected',
            'freecharge' => 'freecharge_connected',
        ];

        foreach ($gatewayFields as $key => $field) {
            if ($user->$field === 'Yes' || $user->$field === 'yes') {
                $gateways[] = $key;
            }
        }

        return $gateways;
    }
}
