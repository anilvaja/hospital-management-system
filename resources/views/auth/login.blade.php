<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{
        fillCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }
    }">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        <!-- SaaS Demo Accounts Panel -->
        <div class="mt-8 pt-6 border-t border-slate-200">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Quick Demo Logins (Click to fill)</p>

            <div class="space-y-2">
                <!-- SaaS Master Super Admin -->
                <button type="button" @click="fillCredentials('saas.admin@hms-saas.com', 'password')"
                        class="w-full text-left p-3 rounded-xl bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 transition flex items-center justify-between group">
                    <div>
                        <div class="text-xs font-bold text-indigo-900">SaaS Owner / Master Admin</div>
                        <div class="text-[11px] text-indigo-700 font-mono">saas.admin@hms-saas.com</div>
                    </div>
                    <span class="text-xs font-semibold text-indigo-600 group-hover:translate-x-1 transition-transform">Use &rarr;</span>
                </button>

                <!-- Hospital 1 Admin -->
                <button type="button" @click="fillCredentials('admin@bhardahospital.com', 'password')"
                        class="w-full text-left p-3 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 transition flex items-center justify-between group">
                    <div>
                        <div class="text-xs font-bold text-slate-800">Bharda Hospital Admin</div>
                        <div class="text-[11px] text-slate-600 font-mono">admin@bhardahospital.com</div>
                    </div>
                    <span class="text-xs font-semibold text-slate-500 group-hover:translate-x-1 transition-transform">Use &rarr;</span>
                </button>

                <!-- Hospital 2 Admin -->
                <button type="button" @click="fillCredentials('admin@apollocare.com', 'password')"
                        class="w-full text-left p-3 rounded-xl bg-slate-50 border border-slate-200 hover:bg-slate-100 transition flex items-center justify-between group">
                    <div>
                        <div class="text-xs font-bold text-slate-800">Apollo Care Clinic Admin</div>
                        <div class="text-[11px] text-slate-600 font-mono">admin@apollocare.com</div>
                    </div>
                    <span class="text-xs font-semibold text-slate-500 group-hover:translate-x-1 transition-transform">Use &rarr;</span>
                </button>
            </div>
        </div>
    </form>
</x-guest-layout>
