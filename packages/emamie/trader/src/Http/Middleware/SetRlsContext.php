<?php

namespace Emamie\Trader\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Emamie\Trader\Services\RlsService;
use Symfony\Component\HttpFoundation\Response;

class SetRlsContext
{
    /**
     * Handle an incoming request.
     * 
     * This middleware extracts the domain from the request and sets the RLS context
     * for PostgreSQL Row Level Security policies.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get domain from request host
        $domain = $this->extractDomain($request);
        
        // Store domain in request attributes for later use
        $request->attributes->set('trader_domain', $domain);
        
        // Get current user ID if authenticated
        $userId = $this->getCurrentUserId($request);
        
        // Get site by domain and store in request
        $site = RlsService::getSiteByDomain($domain);
        if ($site) {
            $request->attributes->set('trader_site', $site);
            $request->attributes->set('trader_site_id', $site->id);
        }
        
        // Set RLS context
        RlsService::setContext($domain, $userId);
        
        try {
            $response = $next($request);
        } finally {
            // Always clear context after request to prevent leakage
            RlsService::clearContext();
        }
        
        return $response;
    }

    /**
     * Extract domain from request host (including port if non-standard)
     * 
     * @param Request $request
     * @return string
     */
    protected function extractDomain(Request $request): string
    {
        // Extract domain from request host
        $host = $request->getHost();
        $port = $request->getPort();
        
        // Include port if present and not standard ports (80, 443)
        if ($port && !in_array($port, [80, 443])) {
            return $host . ':' . $port;
        }
        
        return $host;
    }

    /**
     * Get current user ID from request
     * 
     * @param Request $request
     * @return string|null
     */
    protected function getCurrentUserId(Request $request): ?string
    {
        // Try to get user from request attributes (set by auth middleware)
        $user = $request->attributes->get('waas_user');
        
        if ($user && isset($user->id)) {
            return $user->id;
        }
        
        // Try to get from authenticated user
        if ($request->user()) {
            return $request->user()->id;
        }
        
        return null;
    }
}

