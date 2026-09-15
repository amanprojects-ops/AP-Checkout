<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $today = today();
        $siteSettings = DB::table('site_settings')->first();

        if ($user->isAdmin()) {
            // Admin sees all stats
            $stats = [
                'today_success_amount'  => Order::whereDate('create_date', $today)->success()->sum('amount'),
                'today_success_count'   => Order::whereDate('create_date', $today)->success()->count(),
                'today_pending_amount'  => Order::whereDate('create_date', $today)->pending()->sum('amount'),
                'today_failed_amount'   => Order::whereDate('create_date', $today)->failure()->sum('amount'),
                'total_users'           => User::where('role', 'User')->count(),
                'total_orders'          => Order::count(),
                'total_success_amount'  => Order::success()->sum('amount'),
                'total_pending'         => Order::pending()->count(),
            ];

            $recentOrders = Order::with('user')
                ->orderByDesc('create_date')
                ->limit(10)
                ->get();
        } else {
            // User sees only their own stats
            $stats = [
                'today_success_amount' => Order::forUser($user->id)->whereDate('create_date', $today)->success()->sum('amount'),
                'today_success_count'  => Order::forUser($user->id)->whereDate('create_date', $today)->success()->count(),
                'today_pending_amount' => Order::forUser($user->id)->whereDate('create_date', $today)->pending()->sum('amount'),
                'today_failed_amount'  => Order::forUser($user->id)->whereDate('create_date', $today)->failure()->sum('amount'),
                'total_orders'         => Order::forUser($user->id)->count(),
                'total_success_amount' => Order::forUser($user->id)->success()->sum('amount'),
                'total_pending'        => Order::forUser($user->id)->pending()->count(),
            ];

            $recentOrders = Order::forUser($user->id)
                ->orderByDesc('create_date')
                ->limit(10)
                ->get();
        }

        return view('dashboard.index', compact('stats', 'recentOrders', 'siteSettings', 'user'));
    }
}
