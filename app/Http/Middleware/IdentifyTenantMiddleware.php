<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        TenantContext::clear();

        // 0. SaaS Master Admin routes (/saas-admin*) always run in Landlord mode (all tenants visible)
        if ($request->is('saas-admin*') || $request->routeIs('saas.*')) {
            return $next($request);
        }

        $user = $request->user();
        $tenantId = null;

        // 1. Super Admin override via session when inspecting a specific hospital
        if ($user && ($user->is_super_admin ?? false) && session()->has('saas_active_tenant_id')) {
            $tenantId = session('saas_active_tenant_id');
        }

        // 2. Query parameter resolution (e.g. ?tenant=bharda or ?tenant_id=1)
        if (!$tenantId && $request->has('tenant')) {
            $tenantQuery = $request->input('tenant');
            $tenant = Tenant::where('subdomain', $tenantQuery)
                ->orWhere('slug', $tenantQuery)
                ->first();
            if ($tenant) {
                $tenantId = $tenant->id;
            }
        }

        // 3. Subdomain or Domain resolution (e.g. sample.hospital-management-system.test or bharda.localhost)
        if (!$tenantId) {
            $host = strtolower($request->getHost());
            $appUrl = config('app.url');
            $appHost = strtolower(parse_url($appUrl, PHP_URL_HOST) ?? 'localhost');

            $subdomain = null;

            if ($host !== $appHost && str_contains($host, '.' . $appHost)) {
                // e.g. sample.hospital-management-system.test -> sample
                $subdomain = str_replace('.' . $appHost, '', $host);
            } else {
                $parts = explode('.', $host);
                if (count($parts) > 1 && !in_array($parts[0], ['www', 'localhost', '127'])) {
                    $subdomain = $parts[0];
                }
            }

            if ($subdomain) {
                $tenant = Tenant::where('subdomain', $subdomain)
                    ->orWhere('slug', $subdomain)
                    ->orWhere('domain', $host)
                    ->first();

                if ($tenant) {
                    $tenantId = $tenant->id;
                }
            }
        }

        // 4. Header resolution (useful for API/mobile)
        if (!$tenantId && $request->header('X-Tenant-ID')) {
            $tenantId = (int) $request->header('X-Tenant-ID');
        }

        // 5. Authenticated user's assigned tenant
        if (!$tenantId && $user && $user->tenant_id && !$user->is_super_admin) {
            $tenantId = $user->tenant_id;
        }

        if ($tenantId) {
            $tenant = Tenant::find($tenantId);

            if ($tenant) {
                if (!$tenant->isSubscriptionActive() && !$request->routeIs('saas.*') && !$request->routeIs('logout')) {
                    return response()->view('errors.tenant_suspended', ['tenant' => $tenant], 403);
                }

                TenantContext::setTenant($tenant);
            }
        }

        return $next($request);
    }
}
