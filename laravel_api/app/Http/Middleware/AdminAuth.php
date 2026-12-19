<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\AdminSession;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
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

        if (!$session->admin->is_active) {
            return response()->json(['error' => 'Account is inactive'], 403);
        }

        // Attach admin to request
        $request->admin = $session->admin;

        return $next($request);
    }
}
