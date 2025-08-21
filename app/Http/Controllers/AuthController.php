<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    // ✅ Register + Send verification code
    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'city' => 'required|string',
        ]);

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'city' => $request->city,
            'role_id' => 1,
        ]);

        // Generate 6-digit code
        $code = rand(100000, 999999);

        EmailVerification::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

     

        return response()->json(['message' => 'User created successfully. Verification code sent to email']);
    }

 

    // ✅ Login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        $user = auth()->user();

        // Check email verified
        if (!$user->email_verified_at) {
            return response()->json(['error' => 'Email not verified'], 403);
        }

        $ttlMinutes = config('jwt.ttl', 1440); // Default 1 day

        return response()->json([
            'message' => 'Login successful',
            'expires_in_minutes' => $ttlMinutes
        ])->cookie(
            'token',       // cookie name
            $token,        // JWT
            $ttlMinutes,   // expiration
            '/',           // path
            '127.0.0.1',   // domain (adjust for production)
            false,         // secure -> true only with HTTPS
            true,          // HttpOnly
            false,
            'None'         // SameSite
        );
    }

    // ✅ Get current user
    public function me()
    {
        $user = auth()->user();
        return response()->json($user);
    }

    // ✅ Logout
    public function logout(Request $request)
    {
        auth()->logout();
        $cookie = cookie()->forget('token');
        return response()->json(['message' => 'Logged out'])->withCookie($cookie);
    }
}
