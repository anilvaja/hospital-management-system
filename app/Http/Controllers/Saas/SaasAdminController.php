<?php

namespace App\Http\Controllers\Saas;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantContext;
use App\Services\TenantProvisioningService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaasAdminController extends Controller
{
    public function index()
    {
        $tenants = Tenant::withCount('users')->latest()->paginate(15);
        $totalTenants = Tenant::count();
        $activeTenants = Tenant::where('status', 'active')->count();
        $trialTenants = Tenant::where('trial_ends_at', '>', now())->count();

        return view('saas.admin.index', compact('tenants', 'totalTenants', 'activeTenants', 'trialTenants'));
    }

    public function create()
    {
        return view('saas.admin.create');
    }

    public function store(Request $request, TenantProvisioningService $provisioner)
    {
        // Auto-generate slug and subdomain if missing
        if (!$request->filled('slug') && $request->filled('name')) {
            $request->merge(['slug' => Str::slug($request->input('name'))]);
        }

        if (!$request->filled('subdomain') && $request->filled('name')) {
            $request->merge(['subdomain' => Str::slug($request->input('name'))]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tenants,slug',
            'subdomain' => 'required|string|max:255|unique:tenants,subdomain',
            'domain' => 'nullable|string|max:255|unique:tenants,domain',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'plan' => 'required|in:basic,pro,enterprise',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8',
        ]);

        $tenant = $provisioner->provision($validated);

        return redirect()->route('saas.admin.index')
            ->with('success', "Hospital Tenant '{$tenant->name}' provisioned successfully!");
    }

    public function edit(Tenant $tenant)
    {
        return view('saas.admin.edit', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('tenants')->ignore($tenant->id)],
            'subdomain' => ['required', 'string', 'max:255', Rule::unique('tenants')->ignore($tenant->id)],
            'domain' => ['nullable', 'string', 'max:255', Rule::unique('tenants')->ignore($tenant->id)],
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'plan' => 'required|in:basic,pro,enterprise',
            'status' => 'required|in:active,suspended,trialing',
            'trial_ends_at' => 'nullable|date',
            'subscription_ends_at' => 'nullable|date',
        ]);

        $tenant->update($validated);

        return redirect()->route('saas.admin.index')
            ->with('success', "Hospital Tenant '{$tenant->name}' updated successfully!");
    }

    public function toggleStatus(Tenant $tenant)
    {
        $tenant->status = $tenant->status === 'active' ? 'suspended' : 'active';
        $tenant->save();

        return back()->with('success', "Status for hospital '{$tenant->name}' changed to {$tenant->status}.");
    }

    public function switchTenant(Tenant $tenant)
    {
        session(['saas_active_tenant_id' => $tenant->id]);
        return redirect()->route('dashboard')->with('info', "Switched context to hospital: {$tenant->name}");
    }

    public function exitTenantContext()
    {
        session()->forget('saas_active_tenant_id');
        TenantContext::clear();
        return redirect()->route('saas.admin.index')->with('info', "Returned to SaaS Global Admin Panel");
    }
}
