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
            'role'     => 'required|in:Admin,User',
            'status'   => 'required|in:Active,Banned',
        ]);

        $data = $request->only(['name', 'email', 'mobile', 'company', 'role', 'status']);
        $data['password'] = Hash::make($request->password);
        $data['user_token'] = (string) Str::uuid();
        
        // Generate instance IDs
        $data['instance_id'] = User::generateInstanceId('PhonePe');
        $data['bharatpe_instance_id'] = User::generateInstanceId('BharatPe');
        $data['googlepay_instance_id'] = User::generateInstanceId('GooglePay');
        $data['paytm_instance_id'] = User::generateInstanceId('Paytm');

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
            'role'     => 'required|in:Admin,User',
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
     * Connect merchant manually (Admin)
     */
    public function connectMerchant($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'Merchant']); // If Merchant role exists separately, or just update flags
        return back()->with('success', 'Merchant connected.');
    }

    /**
     * Disconnect merchant manually (Admin)
     */
    public function disconnectMerchant($id)
    {
        $user = User::findOrFail($id);
        $user->update(['role' => 'User']);
        return back()->with('success', 'Merchant disconnected.');
    }
}
