<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Http\Request;

class UserOtpController extends Controller
{
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json(['error' => 'User not found.'], 404);
        }

        $userOtp = UserOtp::where('user_id', $user->id)
            ->where('otp', $validated['otp'])
            ->first();

        if (!$userOtp) {
            return response()->json(['error' => 'Invalid OTP.'], 422);
        }

        if ($userOtp->expires_at < now()) {
            return response()->json(['error' => 'OTP has expired. Please login again.'], 422);
        }

        $userOtp->delete();

        $token = $user->createToken('dealin-token')->plainTextToken;

        return response()->json([
            'message' => 'Login Successful.',
            'token'   => $token,
            'user'    => $user,
        ], 200);
    }
}
