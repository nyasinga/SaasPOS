<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ConditionalTenancy
{
    /**
     * Handle an incoming request.
     * Only initializes tenancy if NOT on a central domain.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Get the host from the request (includes port if present)
            $host = $request->getHost();
            $hostWithPort = $host . ($request->getPort() ? ':' . $request->getPort() : '');
            
            // Also check the server name and HTTP host headers
            $httpHost = $request->server('HTTP_HOST');
            
            // Get central domains from config
            $centralDomains = config('tenancy.central_domains', []);
            $centralDomains[] = env('CENTRAL_DOMAIN');
            $centralDomains = array_unique(array_filter($centralDomains));
            
            // Normalize the array (in case array_filter left null values)
            $centralDomains = array_filter($centralDomains, function($domain) {
                return !empty($domain);
            });
            
            // Identify tenant-friendly base domain (strip first label)
            $baseDomain = $host;
            $hostParts = explode('.', $host);
            if (count($hostParts) >= 2) {
                $baseDomain = implode('.', array_slice($hostParts, -2));
            }

            // Check if current host matches any central domain
            $isCentralDomain = in_array($host, $centralDomains, true) || 
                              in_array($hostWithPort, $centralDomains, true) ||
                              in_array($httpHost, $centralDomains, true);

            // Treat base domain as central only when the host itself has no subdomain (two labels or fewer)
            if (!$isCentralDomain && count($hostParts) <= 2) {
                $isCentralDomain = in_array($baseDomain, $centralDomains, true);
            }
            
            if ($isCentralDomain) {
                // \Log::info('ConditionalTenancy: central domain detected', [
                //     'host' => $host,
                //     'http_host' => $httpHost,
                //     'central_domains' => $centralDomains,
                // ]);
                // Skip tenancy - just continue without initialization
                // Also ensure we're using the default/central database connection
                return $next($request);
            }
            
            // Not on central domain, so initialize tenancy
            if (class_exists(\Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class)) {
                $tenancyMiddleware = app(\Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class);
                // \Log::info('ConditionalTenancy: initializing tenancy by domain', [
                //     'host' => $host,
                // ]);
                return $tenancyMiddleware->handle($request, $next);
            }
        } catch (\Exception $e) {
            \Log::error('ConditionalTenancy middleware error: ' . $e->getMessage(), [
                'host' => $request->getHost(),
            ]);
        }
        
        return $next($request);
    }
}

