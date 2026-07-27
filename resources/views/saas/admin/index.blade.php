<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS Master Control Panel - Hospital Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <!-- Top Navbar -->
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-50 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gradient-to-tr from-indigo-600 to-cyan-500 rounded-xl flex items-center justify-center font-black text-xl text-white shadow-lg shadow-indigo-500/20">
                H
            </div>
            <div>
                <h1 class="text-lg font-bold tracking-tight text-white">SaaS Master Console</h1>
                <p class="text-xs text-slate-400">Hospital Management Platform Super Admin</p>
            </div>
        </div>

        <div class="flex items-center space-x-4">
            @if(session('saas_active_tenant_id'))
                <a href="{{ route('saas.admin.exit-tenant') }}" class="px-3 py-1.5 bg-amber-500/10 border border-amber-500/30 text-amber-300 rounded-lg text-xs font-semibold hover:bg-amber-500/20 transition flex items-center space-x-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Exit Hospital Context</span>
                </a>
            @endif
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-sm font-medium transition">
                Hospital Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        <!-- Flash Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-sky-500/10 border border-sky-500/20 text-sky-400 rounded-xl text-sm font-medium">
                {{ session('info') }}
            </div>
        @endif

        <!-- Metrics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Hospitals</div>
                <div class="text-3xl font-extrabold text-white">{{ $totalTenants }}</div>
                <div class="mt-2 text-xs text-slate-500">Registered SaaS Tenants</div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Active Subscriptions</div>
                <div class="text-3xl font-extrabold text-emerald-400">{{ $activeTenants }}</div>
                <div class="mt-2 text-xs text-slate-500">Operational Hospital Accounts</div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
                <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Active Trials</div>
                <div class="text-3xl font-extrabold text-cyan-400">{{ $trialTenants }}</div>
                <div class="mt-2 text-xs text-slate-500">Hospitals on 14-Day Trial</div>
            </div>
        </div>

        <!-- Tenant Management Table Section -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white">Hospital Tenants</h2>
                    <p class="text-sm text-slate-400">Manage all onboarded medical centers, subdomains, status, and subscriptions</p>
                </div>
                <a href="{{ route('saas.admin.create') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30 transition flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Provision New Hospital</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950 text-slate-400 uppercase text-xs font-semibold border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Hospital Name / Contact</th>
                            <th class="px-6 py-4">Subdomain / Access Links</th>
                            <th class="px-6 py-4">Plan Tier</th>
                            <th class="px-6 py-4">Staff / Users</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @php
                            $appHost = parse_url(config('app.url'), PHP_URL_HOST) ?? 'localhost';
                        @endphp
                        @forelse($tenants as $tenant)
                            @php
                                $subdomainUrl = "http://{$tenant->subdomain}.{$appHost}";
                                $localhostUrl = "http://{$tenant->subdomain}.localhost:8000";
                                $paramUrl = route('dashboard', ['tenant' => $tenant->subdomain]);
                            @endphp
                            <tr class="hover:bg-slate-800/50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white">{{ $tenant->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $tenant->email ?? 'No email set' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col space-y-1">
                                        <span class="font-mono text-xs text-indigo-400 bg-indigo-500/10 px-2.5 py-1 rounded-md border border-indigo-500/20 inline-block w-fit">
                                            {{ $tenant->subdomain ? $tenant->subdomain . '.' . $appHost : ($tenant->domain ?? $tenant->slug) }}
                                        </span>

                                        @if($tenant->subdomain)
                                            <div class="flex items-center space-x-2 text-[11px]">
                                                <a href="{{ $subdomainUrl }}" target="_blank" class="text-cyan-400 hover:underline flex items-center space-x-1" title="Herd/Valet Domain">
                                                    <span>{{ $subdomainUrl }}</span>
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                                </a>
                                                <span class="text-slate-600">|</span>
                                                <a href="{{ $localhostUrl }}" target="_blank" class="text-slate-400 hover:text-white hover:underline font-mono" title="Localhost Port Fallback">
                                                    .localhost:8000
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 uppercase font-bold text-xs tracking-wider">
                                    @if($tenant->plan === 'enterprise')
                                        <span class="px-2.5 py-1 bg-purple-500/10 text-purple-400 border border-purple-500/20 rounded-md">Enterprise</span>
                                    @elseif($tenant->plan === 'pro')
                                        <span class="px-2.5 py-1 bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 rounded-md">Pro Tier</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-slate-800 text-slate-400 rounded-md">Basic</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-300">
                                    {{ $tenant->users_count }} Users
                                </td>
                                <td class="px-6 py-4">
                                    @if($tenant->status === 'active')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Active
                                        </span>
                                    @elseif($tenant->status === 'trialing')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">
                                            Trialing
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-500/10 text-red-400 border border-red-500/20">
                                            Suspended
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('saas.admin.edit', $tenant->id) }}" class="px-3 py-1.5 bg-indigo-600/20 hover:bg-indigo-600/30 text-xs font-semibold text-indigo-300 rounded-lg border border-indigo-500/30 transition inline-block">
                                        Edit Tenant
                                    </a>

                                    <a href="{{ route('saas.admin.switch', $tenant->id) }}" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 rounded-lg border border-slate-700 transition inline-block">
                                        Inspect Portal
                                    </a>

                                    <form method="POST" action="{{ route('saas.admin.toggle-status', $tenant->id) }}" class="inline-block">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 {{ $tenant->status === 'active' ? 'bg-red-500/10 hover:bg-red-500/20 text-red-400 border-red-500/20' : 'bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border-emerald-500/20' }} text-xs font-semibold rounded-lg border transition">
                                            {{ $tenant->status === 'active' ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    No hospital tenants found. Click "Provision New Hospital" to create your first tenant.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($tenants->hasPages())
                <div class="p-6 border-t border-slate-800">
                    {{ $tenants->links() }}
                </div>
            @endif
        </div>
    </main>
</body>
</html>
