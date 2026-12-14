<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of all users (Admin only)
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::query();

            // Filter by role if provided
            if ($request->has('role') && $request->role !== '') {
                $query->where('role', $request->role);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($user) {
                    return '<a href="'.route('admin.users.edit', $user->id).'" class="btn btn-sm btn-glass" style="margin-right:5px;"><i class="ri-edit-line"></i></a>' .
                           '<button type="button" class="btn btn-sm btn-glass text-danger delete-user" data-id="'.$user->id.'"><i class="ri-delete-bin-line"></i></button>';
                })
                ->editColumn('created_at', function ($user) {
                    return $user->created_at ? $user->created_at->format('d M Y, h:i A') : 'N/A';
                })
                ->editColumn('status', function ($user) {
                    $badge = $user->status === 'Active' ? 'success' : 'danger';
                    return '<span class="badge badge-'.$badge.' badge-pill">'.$user->status.'</span>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('admin.users.index');
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|max:100|unique:users',
            'mobile'   => 'required|string|max:15|unique:users',
            'company'  => 'required|string|max:100',
            'password' => 'required|string|min:8',
            'role'     => 'required|in:Admin,User,Merchant',
            'status'   => 'required|in:Active,Banned',
        ]);

        $data = $request->only(['name', 'email', 'mobile', 'company', 'role', 'status']);
        $data['password'] = Hash::make($request->password);
        $data['user_token'] = (string) Str::uuid();
        
        // Generate instance ID
        $data['instance_id'] = User::generateInstanceId();

        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $editUser = User::findOrFail($id);
        return view('admin.users.edit', compact('editUser'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|string|email|max:100|unique:users,email,'.$id,
            'mobile'   => 'required|string|max:15|unique:users,mobile,'.$id,
            'company'  => 'required|string|max:100',
            'role'     => 'required|in:Admin,User,Merchant',
            'status'   => 'required|in:Active,Banned',
            'password' => 'nullable|string|min:8',
            'user_mode'=> 'required|in:Live,Test',
        ]);

        $data = $request->except(['password']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        // Prevent deleting oneself
        if ($user->id === auth()->id()) {
            return response()->json(['status' => false, 'message' => 'Cannot delete your own account.'], 403);
        }
        $user->delete();
        return response()->json(['status' => true, 'message' => 'User deleted successfully.']);
    }

    /**
     * Display a listing of all merchants (Admin only)
     */
    public function merchants(Request $request)
    {
        if ($request->ajax()) {
            $query = User::where('role', '!=', 'Admin');

            if ($request->filled('role')) {
                $query->where('role', $request->role);
            }

            if ($request->filled('gateway')) {
                $gwCol = $request->gateway . '_connected';
                $query->where($gwCol, 'Yes');
            }

            return DataTables::of($query)
                ->addColumn('merchant_info', function ($user) {
                    $company = $user->company ? e($user->company) : 'Personal Account';
                    return '<div><strong style="color:white; font-size:0.95rem;">' . $company . '</strong></div>' .
                           '<div class="text-muted small">' . e($user->name) . '</div>';
                })
                ->addColumn('contact_info', function ($user) {
                    return '<div><i class="ri-phone-line text-muted me-1"></i>' . e($user->mobile) . '</div>' .
                           '<div class="text-muted small"><i class="ri-mail-line me-1"></i>' . e($user->email ?: 'N/A') . '</div>';
                })
                ->addColumn('gateways', function ($user) {
                    $badges = [];
                    if ($user->phonepe_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#5f259f; color:#fff; font-size:0.75rem; margin-right:3px;">PhonePe</span>';
                    }
                    if ($user->paytm_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#00b9f5; color:#000; font-size:0.75rem; margin-right:3px;">Paytm</span>';
                    }
                    if ($user->googlepay_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#4285f4; color:#fff; font-size:0.75rem; margin-right:3px;">GPay</span>';
                    }
                    if ($user->bharatpe_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#00baf2; color:#fff; font-size:0.75rem; margin-right:3px;">BharatPe</span>';
                    }
                    if ($user->hdfc_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#004c8f; color:#fff; font-size:0.75rem; margin-right:3px;">HDFC</span>';
                    }
                    if ($user->sbi_connected === 'Yes') {
                        $badges[] = '<span class="badge" style="background:#280071; color:#fff; font-size:0.75rem; margin-right:3px;">SBI</span>';
                    }
                    return count($badges) ? implode(' ', $badges) : '<span class="text-muted small">No Gateway</span>';
                })
                ->addColumn('wallet_formatted', function ($user) {
                    return '<span class="fw-bold text-success" style="font-size:1rem;">₹' . number_format($user->wallet_balance ?? 0, 2) . '</span>';
                })
                ->editColumn('role', function ($user) {
                    if ($user->role === 'Merchant') {
                        return '<span class="badge badge-success badge-pill">Merchant</span>';
                    }
                    return '<span class="badge badge-secondary badge-pill">User</span>';
                })
                ->editColumn('status', function ($user) {
                    $badge = $user->acc_ban === 'off' ? 'success' : 'danger';
                    $text = $user->acc_ban === 'off' ? 'Active' : 'Banned';
                    return '<span class="badge badge-'.$badge.' badge-pill">'.$text.'</span>';
                })
                ->addColumn('action', function ($user) {
                    $editUrl = route('admin.users.edit', $user->id);
                    $btn = '<a href="'.$editUrl.'" class="btn btn-sm btn-glass me-1" title="Edit Merchant"><i class="ri-edit-line"></i></a>';
                    if ($user->role === 'Merchant') {
                        $btn .= '<form action="'.route('admin.merchants.disconnect', $user->id).'" method="POST" class="d-inline">'.csrf_field().
                                '<button type="submit" class="btn btn-sm btn-glass text-warning" title="Demote to User"><i class="ri-user-unfollow-line"></i> Demote</button></form>';
                    } else {
                        $btn .= '<form action="'.route('admin.merchants.connect', $user->id).'" method="POST" class="d-inline">'.csrf_field().
                                '<button type="submit" class="btn btn-sm btn-glass text-success" title="Promote to Merchant"><i class="ri-user-star-line"></i> Make Merchant</button></form>';
                    }
                    return $btn;
                })
                ->rawColumns(['merchant_info', 'contact_info', 'gateways', 'wallet_formatted', 'role', 'status', 'action'])
                ->make(true);
        }

        $totalMerchants = User::where('role', 'Merchant')->count();
        $totalUsers = User::where('role', '!=', 'Admin')->count();
        $totalWalletBalance = (float) User::where('role', '!=', 'Admin')->sum('wallet_balance');
        $connectedGatewaysCount = User::where('role', '!=', 'Admin')
            ->where(function($q) {
                $q->where('phonepe_connected', 'Yes')
                  ->orWhere('paytm_connected', 'Yes')
                  ->orWhere('googlepay_connected', 'Yes')
                  ->orWhere('bharatpe_connected', 'Yes')
                  ->orWhere('hdfc_connected', 'Yes')
                  ->orWhere('sbi_connected', 'Yes');
            })->count();

        return view('admin.merchants.index', compact(
            'totalMerchants',
            'totalUsers',
            'totalWalletBalance',
            'connectedGatewaysCount'
        ));
    }

    /**
     * Connect merchant manually (Admin)
     */
    public function connectMerchant($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'Merchant']);
        return back()->with('success', "Merchant {$user->name} promoted to Merchant status.");
    }

    /**
     * Disconnect merchant manually (Admin)
     */
    public function disconnectMerchant($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'User']);
        return back()->with('success', "Merchant {$user->name} reverted to regular User.");
    }
}
