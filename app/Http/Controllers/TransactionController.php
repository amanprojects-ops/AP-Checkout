<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * User's transaction list page
     */
    public function index()
    {
        $siteSettings = DB::table('site_settings')->first();
        return view('transactions.index', compact('siteSettings'));
    }

    /**
     * DataTables AJAX data — User's own orders
     * Fixes: user_mode='2' missing column bug — now uses user_id properly
     */
    public function data()
    {
        $user = Auth::user();

        $query = Order::where('user_id', $user->id)
            ->select([
                'id', 'customer_mobile', 'byteTransactionId', 'create_date',
                'method', 'gateway_txn', 'utr', 'order_id', 'amount', 'status'
            ]);

        return datatables()->eloquent($query)
            ->addColumn('status_badge', function ($row) {
                $cls = match ($row->status) {
                    'SUCCESS' => 'bg-success',
                    'PENDING' => 'bg-warning',
                    'FAILURE' => 'bg-danger',
                    default   => 'bg-secondary',
                };
                return '<span class="badge ' . $cls . '">' . $row->status . '</span>';
            })
            ->addColumn('amount_fmt', function ($row) {
                return '₹' . number_format($row->amount, 2);
            })
            ->rawColumns(['status_badge'])
            ->make(true);
    }

    /**
     * Single transaction detail
     */
    public function show(int $id)
    {
        $user  = Auth::user();
        $order = Order::where('id', $id)
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->firstOrFail();

        $siteSettings = DB::table('site_settings')->first();
        return view('transactions.show', compact('order', 'siteSettings'));
    }

    // ─── Admin routes ──────────────────────────────────────────────────────

    /**
     * Admin — all transactions (orders table)
     */
    public function adminIndex()
    {
        $siteSettings = DB::table('site_settings')->first();
        return view('admin.transactions.index', compact('siteSettings'));
    }

    /**
     * Admin DataTables — all orders
     */
    public function adminData()
    {
        $query = Order::with('user')->select([
            'id', 'user_id', 'customer_mobile', 'byteTransactionId', 'create_date',
            'method', 'gateway_txn', 'utr', 'order_id', 'amount', 'status'
        ]);

        return datatables()->eloquent($query)
            ->addColumn('user_name', fn ($row) => $row->user?->name ?? 'N/A')
            ->addColumn('status_badge', function ($row) {
                $cls = match ($row->status) {
                    'SUCCESS' => 'bg-success',
                    'PENDING' => 'bg-warning',
                    'FAILURE' => 'bg-danger',
                    default   => 'bg-secondary',
                };
                return '<span class="badge ' . $cls . '">' . $row->status . '</span>';
            })
            ->addColumn('amount_fmt', fn ($row) => '₹' . number_format($row->amount, 2))
            ->rawColumns(['status_badge'])
            ->make(true);
    }

    /**
     * Admin — reports table (HDFC/gateway reports)
     * Fixes: status comparison — was using == 3, now uses proper string values
     */
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate   = $request->input('end_date', now()->format('Y-m-d'));
        $gateway   = $request->input('gateway');

        $query = Order::whereDate('create_date', '>=', $startDate)
            ->whereDate('create_date', '<=', $endDate);

        if ($gateway) {
            $query->where('method', $gateway);
        }

        $stats = [
            'success_amount' => (clone $query)->success()->sum('amount'),
            'failed_amount'  => (clone $query)->failure()->sum('amount'),
            'pending_amount' => (clone $query)->pending()->sum('amount'),
        ];

        $siteSettings = DB::table('site_settings')->first();
        return view('admin.transactions.reports', compact('siteSettings', 'stats'));
    }
}
