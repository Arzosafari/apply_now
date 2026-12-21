<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        \Log::info('LogRequest middleware', [
            'method' => $request->method(),
            'url' => $request->url(),
            'path' => $request->path(),
            'full_url' => $request->fullUrl(),
            'is_api' => str_starts_with($request->path(), 'api'),
        ]);

        $response = $next($request);

        \Log::info('LogRequest after next', [
            'status' => $response->getStatusCode(),
            'has_location' => $response->headers->has('location'),
            'location' => $response->headers->get('location'),
        ]);

        // For API requests, prevent redirects
        if (str_starts_with($request->path(), 'api') && $response->isRedirect()) {
            $response->headers->remove('location');
            return response()->json(['error' => 'Redirect prevented'], $response->getStatusCode());
        }

        return $response;
    }
}
