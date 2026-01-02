<?php

namespace Emamie\Trader\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExtractBearerToken
{
    /**
     * Handle an incoming request.
     *
     * Extract Bearer token from Authorization header and add it to request attributes
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');
        
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            // Extract token and remove quotes if present
            $token = trim($matches[1], '"\'');
            // Add token to request attributes so controllers can access it
            $request->attributes->set('bearer_token', $token);
        } else {
            $request->attributes->set('bearer_token', null);
        }

        return $next($request);
    }
}

