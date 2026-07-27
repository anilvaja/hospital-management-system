<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                    <div class="p-2 rounded-xl bg-emerald-500/10 text-emerald-600 border border-emerald-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span>System Settings & Hospital Customization</span>
                </h2>
                <p class="text-xs text-slate-500 font-medium mt-1">Configure hospital branding, dynamic logo, layout theme colors, contact details, and financial parameters.</p>
            </div>
            <div>
                <a href="{{ route('admin.settings.backup') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-md transition">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Export Database Backup (.sqlite)</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-8" x-data="{
        preset: '{{ $setting->theme_preset ?? 'emerald' }}',
        primary: '{{ $setting->primary_color ?? '#10b981' }}',
        secondary: '{{ $setting->secondary_color ?? '#0f172a' }}',
        accent: '{{ $setting->accent_color ?? '#0d9488' }}',
        setPreset(name, p, s, a) {
            this.preset = name;
            this.primary = p;
            this.secondary = s;
            this.accent = a;
        }
    }">

        <!-- Success Flash Message -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs font-bold">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 space-y-1 shadow-sm">
                <div class="font-bold text-xs">Please correct the following errors:</div>
                <ul class="list-disc list-inside text-xs text-rose-700 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- 1. Branding & Hospital Logo -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-white flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Hospital Identity & Dynamic Logo</h3>
                        <p class="text-xs text-slate-500">Update the official organization name, tagline, and brand logo displayed across navigation, sidebars, and PDFs.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hospital Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="hospital_name" value="{{ old('hospital_name', $setting->hospital_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="e.g. Bharda Hospital & Research Center">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tagline / Subtitle</label>
                        <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline ?? 'Medical System') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="e.g. Medical System / Multi-Specialty Hospital">
                    </div>

                    <!-- Logo Upload Section -->
                    <div class="md:col-span-2 space-y-3">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Hospital Logo Image</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <!-- Current Logo Preview -->
                            <div class="relative shrink-0">
                                @if($setting->logo_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($setting->logo_path))
                                    <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Hospital Logo" class="w-20 h-20 object-contain rounded-2xl bg-white p-2 border border-slate-300 shadow-md">
                                @else
                                    <div class="w-20 h-20 rounded-2xl bg-slate-900 text-white flex items-center justify-center p-3 border border-slate-700 shadow-md">
                                        <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 space-y-2">
                                <input type="file" name="logo" accept="image/png,image/jpeg,image/svg+xml,image/webp" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-500/10 file:text-emerald-700 hover:file:bg-emerald-500/20 cursor-pointer">
                                <p class="text-[11px] text-slate-500 font-medium">Recommended: PNG or SVG with transparent background (Max file size: 10MB).</p>
                                
                                @if($setting->logo_path)
                                    <div class="flex items-center gap-2 pt-1">
                                        <input type="checkbox" id="remove_logo" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                        <label for="remove_logo" class="text-xs font-bold text-rose-600 cursor-pointer">Reset to Default System Logo</label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Dynamic Theme & Accent Colors -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-500 to-purple-500 text-white flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Dynamic Theme & Accent Colors</h3>
                        <p class="text-xs text-slate-500">Customize layout primary accents, top bar header color, and overall UI aesthetic palette.</p>
                    </div>
                </div>

                <!-- Theme Presets -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Quick Color Presets</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                        <!-- Emerald -->
                        <button type="button" @click="setPreset('emerald', '#10b981', '#0f172a', '#0d9488')" :class="preset === 'emerald' ? 'ring-2 ring-emerald-500 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-emerald-500"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-900"></span>
                                <span class="w-4 h-4 rounded-full bg-teal-600"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Emerald</div>
                            <div class="text-[10px] text-slate-500">Medical Default</div>
                        </button>

                        <!-- Indigo -->
                        <button type="button" @click="setPreset('indigo', '#6366f1', '#1e1b4b', '#4f46e5')" :class="preset === 'indigo' ? 'ring-2 ring-indigo-500 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-indigo-500"></span>
                                <span class="w-4 h-4 rounded-full bg-indigo-950"></span>
                                <span class="w-4 h-4 rounded-full bg-indigo-600"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Indigo</div>
                            <div class="text-[10px] text-slate-500">Clinical Blue</div>
                        </button>

                        <!-- Blue -->
                        <button type="button" @click="setPreset('blue', '#0284c7', '#0f172a', '#0284c7')" :class="preset === 'blue' ? 'ring-2 ring-sky-500 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-sky-600"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-900"></span>
                                <span class="w-4 h-4 rounded-full bg-sky-500"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Ocean Blue</div>
                            <div class="text-[10px] text-slate-500">Corporate</div>
                        </button>

                        <!-- Rose -->
                        <button type="button" @click="setPreset('rose', '#f43f5e', '#4c0519', '#e11d48')" :class="preset === 'rose' ? 'ring-2 ring-rose-500 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-rose-500"></span>
                                <span class="w-4 h-4 rounded-full bg-rose-950"></span>
                                <span class="w-4 h-4 rounded-full bg-rose-600"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Rose Care</div>
                            <div class="text-[10px] text-slate-500">Pediatrics/Warm</div>
                        </button>

                        <!-- Violet -->
                        <button type="button" @click="setPreset('violet', '#8b5cf6', '#2e1065', '#7c3aed')" :class="preset === 'violet' ? 'ring-2 ring-violet-500 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-violet-500"></span>
                                <span class="w-4 h-4 rounded-full bg-violet-950"></span>
                                <span class="w-4 h-4 rounded-full bg-violet-600"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Violet Modern</div>
                            <div class="text-[10px] text-slate-500">Luxury Theme</div>
                        </button>

                        <!-- Dark Slate -->
                        <button type="button" @click="setPreset('dark', '#3b82f6', '#090d16', '#2563eb')" :class="preset === 'dark' ? 'ring-2 ring-slate-900 border-transparent shadow-lg scale-105' : 'border-slate-200 hover:border-slate-300'" class="p-3 rounded-2xl border bg-slate-50 text-left transition-all">
                            <div class="flex items-center gap-1.5 mb-2">
                                <span class="w-4 h-4 rounded-full bg-blue-500"></span>
                                <span class="w-4 h-4 rounded-full bg-slate-950"></span>
                                <span class="w-4 h-4 rounded-full bg-blue-600"></span>
                            </div>
                            <div class="text-xs font-bold text-slate-900">Deep Slate</div>
                            <div class="text-[10px] text-slate-500">High Contrast</div>
                        </button>
                    </div>
                    <input type="hidden" name="theme_preset" x-model="preset">
                </div>

                <!-- Custom Hex Pickers -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Primary Accent Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="primary" class="w-12 h-10 rounded-xl border border-slate-300 cursor-pointer p-1">
                            <input type="text" name="primary_color" x-model="primary" class="flex-1 px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold uppercase text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Navigation Header & Sidebar</label>
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="secondary" class="w-12 h-10 rounded-xl border border-slate-300 cursor-pointer p-1">
                            <input type="text" name="secondary_color" x-model="secondary" class="flex-1 px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold uppercase text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Secondary Accent</label>
                        <div class="flex items-center gap-3">
                            <input type="color" x-model="accent" class="w-12 h-10 rounded-xl border border-slate-300 cursor-pointer p-1">
                            <input type="text" name="accent_color" x-model="accent" class="flex-1 px-4 py-2 rounded-xl border border-slate-300 text-xs font-bold uppercase text-slate-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Contact & Location Information -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h32a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 0l9 7 9-7"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Contact & Address Details</h3>
                        <p class="text-xs text-slate-500">Official hospital contact numbers, email address, and location details rendered on invoice footers and PDF documents.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hospital Email</label>
                        <input type="email" name="hospital_email" value="{{ old('hospital_email', $setting->hospital_email) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="contact@bhardahospital.com">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hospital Phone</label>
                        <input type="text" name="hospital_phone" value="{{ old('hospital_phone', $setting->hospital_phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="+91 98250 11111">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Full Hospital Address</label>
                        <textarea name="hospital_address" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Pipaliya Nagar, State Highway 31, Keshod, Junagadh - 362220, Gujarat">{{ old('hospital_address', $setting->hospital_address) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- 4. Financial & Regional Settings -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xl space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Financial & Regional Parameters</h3>
                        <p class="text-xs text-slate-500">Define global billing currency symbols, GST/Tax percentage rules, and system timezone.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Currency Symbol</label>
                        <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $setting->currency_symbol) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="₹">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Currency Code</label>
                        <input type="text" name="currency_code" value="{{ old('currency_code', $setting->currency_code) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="INR">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tax Rate (%)</label>
                        <input type="number" step="0.01" min="0" max="100" name="tax_percentage" value="{{ old('tax_percentage', $setting->tax_percentage) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="18.00">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Timezone</label>
                        <select name="timezone" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                            <option value="Asia/Kolkata" {{ old('timezone', $setting->timezone) == 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST)</option>
                            <option value="UTC" {{ old('timezone', $setting->timezone) == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="America/New_York" {{ old('timezone', $setting->timezone) == 'America/New_York' ? 'selected' : '' }}>America/New_York (EST)</option>
                            <option value="Europe/London" {{ old('timezone', $setting->timezone) == 'Europe/London' ? 'selected' : '' }}>Europe/London (GMT)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end gap-4 pt-4">
                <button type="submit" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-2xl shadow-lg shadow-emerald-600/30 transition-all hover:scale-105 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Save System Settings</span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
