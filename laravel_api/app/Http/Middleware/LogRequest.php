<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LogRequest
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // For API requests, convert redirects to JSON errors
        if (str_starts_with($request->path(), 'api') && $response->isRedirect()) {
            $location = $response->headers->get('location');
            return response()->json([
                'error' => 'Redirect prevented',
                'location' => $location,
            ], $response->getStatusCode());
        }

        return $response;
    }
}
