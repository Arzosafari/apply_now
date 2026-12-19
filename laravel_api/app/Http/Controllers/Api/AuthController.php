<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        if (!$admin->is_active) {
            return response()->json(['error' => 'Account is inactive'], 403);
        }

        // Generate session token
        $token = bin2hex(random_bytes(32));
        $csrfToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);
        $expiresAt = now()->addHours(24);

        AdminSession::create([
            'token_hash' => $tokenHash,
            'admin_id' => $admin->id,
            'csrf_token' => $csrfToken,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => $expiresAt,
        ]);

        $admin->update(['last_login_at' => now()]);

        return response()->json([
            'token' => $token,
            'csrf_token' => $csrfToken,
            'admin' => [
                'id' => $admin->id,
                'email' => $admin->email,
                'first_name' => $admin->first_name,
                'last_name' => $admin->last_name,
                'role' => $admin->role,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            $tokenHash = hash('sha256', $token);
            AdminSession::where('token_hash', $tokenHash)->delete();
        }

        return response()->json(['ok' => true]);
    }

    public function me(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return response()->json(['error' => 'No token provided'], 401);
        }

        $tokenHash = hash('sha256', $token);
        $session = AdminSession::where('token_hash', $tokenHash)
            ->where('expires_at', '>', now())
            ->with('admin')
            ->first();

        if (!$session) {
            return response()->json(['error' => 'Invalid or expired token'], 401);
        }

        return response()->json([
            'id' => $session->admin->id,
            'email' => $session->admin->email,
            'first_name' => $session->admin->first_name,
            'last_name' => $session->admin->last_name,
            'role' => $session->admin->role,
        ]);
    }
}
