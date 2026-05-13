<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    // Role ID map — used across all methods
    private $roleMap = [
        1 => 'admin',
        2 => 'seller',
        3 => 'buyer',
    ];

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role_id'  => 'nullable|integer',
        ]);

        $user = User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => bcrypt($request->password),
            'role_id'     => $request->role_id ?? 3,
            'is_verified' => true,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'      => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'role_id' => $user->role_id,
                'role'    => $this->roleMap[$user->role_id] ?? 'buyer',
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user  = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'      => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'role_id' => $user->role_id,
                'role'    => $this->roleMap[$user->role_id] ?? 'buyer',
            ],
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'otp'     => 'required|string',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->otp !== $request->otp) {
            return response()->json(['message' => 'Invalid OTP'], 422);
        }

        if (now()->isAfter($user->otp_expires_at)) {
            return response()->json(['message' => 'OTP has expired'], 422);
        }

        $user->update([
            'is_verified'    => true,
            'otp'            => null,
            'otp_expires_at' => null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'      => $user->id,
                'name'    => $user->name,
                'email'   => $user->email,
                'role_id' => $user->role_id,
                'role'    => $this->roleMap[$user->role_id] ?? 'buyer',
            ],
        ]);
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['user_id' => 'required|integer']);

        $user = User::findOrFail($request->user_id);
        $otp  = rand(100000, 999999);

        $user->update([
            'otp'            => $otp,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        Mail::raw("Your new Dealin verification code is: $otp", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Dealin — New Verification Code');
        });

        return response()->json(['message' => 'OTP resent successfully']);
    }
    public function profile()
{
    return response()->json(Auth::user());
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name'                  => 'sometimes|string|max:255',
        'email'                 => 'sometimes|email|unique:users,email,' . $user->id,
        'current_password'      => 'sometimes|required_with:password',
        'password'              => 'sometimes|min:8|confirmed',
        'password_confirmation' => 'sometimes',
    ]);

    if ($request->filled('current_password')) {
        if (!\Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }
    }

    $user->update(array_filter([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => $request->filled('password')
            ? \Hash::make($request->password)
            : null,
    ]));

    return response()->json($user);
}

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}