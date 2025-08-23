<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
 use App\Models\PendingUser;
class AuthController extends Controller
{
 

public function register(Request $request)
{
    $request->validate([
        'full_name' => 'required|string',
        'email' => 'required|string|email|unique:users|unique:pending_users',
        'password' => 'required|string|min:8|confirmed',
        'city' => 'required|string',
    ]);

    // Store in pending_users
    $pending = PendingUser::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'city' => $request->city,
        'role_id' => 1,
    ]);

    // Generate verification code
    $code = rand(100000, 999999);

    EmailVerification::create([
        'pending_user_id' => $pending->id,
        'code' => $code,
        'purpose' => 'register',
        'expires_at' => now()->addMinutes(15),
    ]);

    Mail::raw("هاد هو الكود ديالك للتفعيل: $code", function ($message) use ($request) {
        $message->to($request->email)
                ->subject('Verification Code');
    });


    // Return pending_id to React (store internally, not user input)
    return response()->json([
        'message' => 'Verification code sent to email',
        'pending_id' => $pending->id
    ]);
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
        if (!$user->email_verified_at){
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

    // ✅ Forgot Password
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'Email not found'], 404);
        }

        $code = rand(100000, 999999);

        EmailVerification::create([
            'user_id'    => $user->id,
            'purpose'    => 'forgot_password',
            'code'       => $code,
            'expires_at' => now()->addMinutes(15),
        ]);

        Mail::raw("هاد هو الكود ديالك للتفعيل: $code", function ($message) use ($request) {
        $message->to($request->email)
                ->subject('Verification Code');
        });

        // Return something your frontend can store (e.g., user_id)
        return response()->json([
            'message' => 'forgot password code sent to email',
            'user_id' => $user->id, // store in state/localStorage (not typed by user)
        ]);
    }


    // ✅ Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user(); // المستخدم الحالي بعد تسجيل الدخول

        // تحقق من الباسورد القديم
        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json(['message' => 'الباسورد القديم غير صحيح'], 400);
        }

        // تحديث الباسورد
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'تم تحديث الباسورد بنجاح']);
}


}
