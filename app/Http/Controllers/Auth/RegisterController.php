<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $siteSettings = \DB::table('site_settings')->first();
        return view('auth.register', compact('siteSettings'));
    }

    public function register(Request $request)
    {
        // Validate — fixes SQL injection via Eloquent + validation
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'mobile'   => 'required|digits:10|unique:users,mobile',
            'email'    => 'required|email|unique:users,email',
            'company'  => 'required|string|max:255',
            'aadhaar'  => 'required|digits:12|unique:users,aadhaar',
            'pan'      => ['required', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/', 'unique:users,pan'],
            'location' => 'required|string|max:255',
            'pin'      => 'required|digits:6',
            'password' => ['required', Password::min(8)->letters()->numbers()],
            'terms'    => 'required|accepted',
        ], [
            'mobile.unique'  => 'यह Mobile Number पहले से registered है।',
            'email.unique'   => 'यह Email पहले से registered है।',
            'aadhaar.unique' => 'यह Aadhaar Number पहले से registered है।',
            'pan.unique'     => 'यह PAN Number पहले से registered है।',
            'pan.regex'      => 'PAN Number format invalid है। (Example: ABCDE1234F)',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $expiryDate = now()->addDays(3)->toDateString();

        $user = User::create([
            'name'        => $request->name,
            'mobile'      => $request->mobile,
            'email'       => $request->email,
            'company'     => $request->company,
            'aadhaar'     => $request->aadhaar,
            'pan'         => strtoupper($request->pan),
            'location'    => $request->location,
            'pin'         => $request->pin,
            'password'    => $request->password, // Auto-hashed via $casts
            'role'        => 'User',
            'user_token'  => User::generateUserToken(),
            'expiry'      => $expiryDate,
            'instance_id' => User::generateInstanceId(),
        ]);

        if ($user) {
            // Optional: Send welcome SMS/WhatsApp
            return redirect()->route('login')
                ->with('success', 'Registration successful! Please login.');
        }

        return back()->with('error', 'Registration failed. Please try again.')->withInput();
    }
}
