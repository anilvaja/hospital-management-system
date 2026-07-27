<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provision New Hospital Tenant - SaaS Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-50 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <a href="{{ route('saas.admin.index') }}" class="w-10 h-10 bg-slate-800 hover:bg-slate-700 rounded-xl flex items-center justify-center text-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg font-bold text-white">Provision New Hospital Tenant</h1>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-6 py-8">
        <form method="POST" action="{{ route('saas.admin.store') }}" class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl space-y-6">
            @csrf

            <div>
                <h2 class="text-xl font-bold text-white mb-1">Hospital Information</h2>
                <p class="text-sm text-slate-400">Configure tenant details and access domain</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Hospital / Clinic Name</label>
                    <input type="text" name="name" required placeholder="e.g. City Care Hospital" value="{{ old('name') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Subdomain (e.g., citycare)</label>
                    <input type="text" name="subdomain" required placeholder="e.g. citycare" value="{{ old('subdomain') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('subdomain') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Contact Email</label>
                    <input type="email" name="email" required placeholder="contact@citycare.com" value="{{ old('email') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Contact Phone</label>
                    <input type="text" name="phone" placeholder="+1 555-0199" value="{{ old('phone') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Subscription Plan Tier</label>
                <select name="plan" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    <option value="basic">Basic Tier (OPD & Patients)</option>
                    <option value="pro" selected>Pro Tier (OPD + IPD + Pharmacy + Billing)</option>
                    <option value="enterprise">Enterprise Tier (Full Suite + Priority Support)</option>
                </select>
            </div>

            <div class="pt-6 border-t border-slate-800">
                <h2 class="text-xl font-bold text-white mb-1">Primary Hospital Super Admin Account</h2>
                <p class="text-sm text-slate-400">Default administrator credentials to log into this tenant</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Admin Name</label>
                    <input type="text" name="admin_name" required placeholder="Dr. John Smith" value="{{ old('admin_name') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('admin_name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Admin Email</label>
                    <input type="email" name="admin_email" required placeholder="admin@citycare.com" value="{{ old('admin_email') }}"
                           class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                    @error('admin_email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Admin Password</label>
                <input type="password" name="admin_password" required placeholder="••••••••••••"
                       class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-200 focus:outline-none focus:border-indigo-500 text-sm">
                @error('admin_password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 flex items-center justify-end space-x-4">
                <a href="{{ route('saas.admin.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-sm font-medium transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/30 transition">
                    Provision Hospital Tenant
                </button>
            </div>
        </form>
    </main>
</body>
</html>
