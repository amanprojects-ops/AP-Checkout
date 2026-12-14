<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\PaymentRouterService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaymentLinkController extends Controller
{
    /**
     * Show Payment Links Management (Dashboard)
     */
    public function index()
    {
        // Simple list for demonstration. In reality, you'd have a PaymentLink model.
        return view('links.index');
    }

    /**
     * Public page to show the Payment Link / Checkout UI
     * Token here refers to the user_token or a specific link token.
     */
    public function show($token)
    {
        $user = User::where('user_token', $token)->firstOrFail();

        // Check if account active
        if ($user->isAccountBanned()) {
            abort(403, 'Merchant account suspended.');
        }

        $siteSettings = \DB::table('site_settings')->first();

        return view('payment.show', compact('user', 'token', 'siteSettings'));
    }

    /**
     * Process payment from the public Payment Link page
     */
    public function process(Request $request, $token)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'mobile' => 'required|digits:10',
            'name'   => 'nullable|string|max:100',
            'route'  => 'required|in:phonePe,bharatPe,googlePay,paytm,hdfc,sbi,mobikwik,freecharge',
        ]);

        $user = User::where('user_token', $token)->firstOrFail();

        if ($user->isAccountBanned()) {
            return back()->with('error', 'Merchant account is suspended.');
        }

        $orderId = 'PAY' . strtoupper(Str::random(12));

        $order = Order::create([
            'order_id'        => $orderId,
            'user_token'      => $user->user_token,
            'user_id'         => $user->id,
            'status'          => 'PENDING',
            'amount'          => $request->amount,
            'customer_mobile' => $request->mobile,
            'customer_name'   => $request->name,
            'redirect_url'    => route('payment.success', ['order' => $orderId]),
            'method'          => $request->route,
            'user_mode'       => '2',
            'create_date'     => now(),
        ]);

        try {
            $router = app(PaymentRouterService::class);
            $result = $router->route($request->route, $order, $user, $request->all());

            $redirectUrl = $result['payment_url'] ?? $result['upiLink'] ?? null;
            if (isset($result['status']) && $result['status'] === true && $redirectUrl) {
                return redirect($redirectUrl);
            }

            return back()->with('error', $result['message'] ?? 'Gateway failed to initiate transaction.');

        } catch (\Exception $e) {
            $order->update(['status' => 'FAILURE']);
            \Log::error('Payment link process error: ' . $e->getMessage());
            return back()->with('error', 'Unable to connect to payment gateway. Try again later.');
        }
    }

    /**
     * Public page to show Payment Success/Status
     */
    public function success(Request $request, $orderId)
    {
        $order = Order::where('order_id', $orderId)->firstOrFail();
        return view('payment.success', compact('order'));
    }
}
