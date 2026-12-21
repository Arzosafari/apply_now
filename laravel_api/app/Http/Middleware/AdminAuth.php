<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AdminSession;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        \Log::info('AdminAuth called', [
            'method' => $request->method(),
            'path' => $request->path(),
            'url' => $request->url(),
            'expects_json' => $request->expectsJson(),
        ]);

        // Handle OPTIONS preflight request
        if ($request->method() === 'OPTIONS') {
            return response()
                ->header('Access-Control-Allow-Origin', '*')
                ->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS')
                ->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-CSRF-Token')
                ->header('Access-Control-Max-Age', '86400')
                ->setStatusCode(200);
        }

        $token = $request->bearerToken();

        if (!$token) {
            \Log::info('No token provided');
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $session = AdminSession::where('token_hash', hash('sha256', $token))
            ->where('expires_at', '>', now())
            ->first();

        if (!$session) {
            \Log::info('Invalid or expired token', ['token_hash' => hash('sha256', $token)]);
            return response()->json(['error' => 'Invalid or expired token'], 401);
        }

        // Attach admin to request for use in controllers
        $request->attributes->set('admin_id', $session->admin_id);

        $response = $next($request);
        
        \Log::info('After next', [
            'status' => $response->getStatusCode(),
            'has_location' => $response->headers->has('location'),
            'location' => $response->headers->get('location'),
        ]);
        
        // Add CORS headers
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-CSRF-Token');
        
        // Remove any redirect headers
        $response->headers->remove('location');
        
        return $response;
    }
}
