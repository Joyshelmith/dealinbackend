<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (sha1($user->email) !== $hash) {
            return response()->json(['error' => 'Invalid verification link.'], 403);
        }

        if ($user->is_active) {
            return response()->json(['message' => 'Email already verified.'], 200);
        }

        $user->is_active         = true;
        $user->email_verified_at = now();
        $user->save();

        return response()->json(['message' => 'Email Verified Successfully. You may now log in.'], 200);
    }
}
