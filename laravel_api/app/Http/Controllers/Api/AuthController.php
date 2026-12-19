<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\AdminSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $validated['email'])->first();

        if (!$admin || !Hash::check($validated['password'], $admin->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        if (!$admin->is_active) {
            return response()->json(['error' => 'Account is inactive'], 403);
        }

        // Create session
        $token = Str::random(64);
        $csrfToken = Str::random(64);

        AdminSession::create([
            'token_hash' => hash('sha256', $token),
            'admin_id' => $admin->id,
            'csrf_token' => $csrfToken,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => now()->addHours(24),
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
            AdminSession::where('token_hash', hash('sha256', $token))->delete();
        }

        return response()->json(['ok' => true]);
    }

    public function me(Request $request)
    {
        // For now, simple implementation - in production use proper auth middleware
        return response()->json(['admin' => null]);
    }
}
