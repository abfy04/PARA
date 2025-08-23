<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EmailVerification;
use App\Models\PendingUser;
class VerifyEmailController extends Controller
{
    
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'pending_user_id' => 'required|integer',
            'code' => 'required|string',
        ]);

        $verification = EmailVerification::where('pending_user_id', $request->pending_user_id)
            ->where('code', $request->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$verification) {
            return response()->json(['message' => 'Invalid or expired code'], 400);
        }

        $pending = PendingUser::findOrFail($request->pending_user_id);

        // Create actual user
        $user = User::create([
            'full_name' => $pending->full_name,
            'email' => $pending->email,
            'password' => $pending->password,
            'city' => $pending->city,
            'role_id' => 1,
            'email_verified_at' => now(),
        ]);

        // Delete pending and verification
        $pending->delete();
        $verification->delete();

        return response()->json(['message' => 'Email verified successfully', 'user' => $user]);
    }

    public function verifyUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'code' => 'required|string',
        ]);

        $verification = EmailVerification::where('user_id', $request->user_id)
            ->where('code', $request->code)
            ->where('expires_at', '>', now())
            ->first();

        if (!$verification) {
            return response()->json(['message' => 'Invalid or expired code'], 400);
        }

        $user = User::findOrFail($request->user_id);
        $user->email_verified_at = now();
        $user->save();

        // Delete verification
        $verification->delete();

        return response()->json(['message' => 'Email verified successfully', 'user' => $user]);
    }

}
