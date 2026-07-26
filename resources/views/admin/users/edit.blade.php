<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Staff Account: {{ $user->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name *</label>
                            <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email / Login ID *</label>
                            <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">New Password (Leave blank to keep unchanged)</label>
                            <input type="password" name="password" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Assign System Role *</label>
                            <select name="role" required class="w-full rounded-xl border-slate-300 text-xs font-bold text-indigo-900">
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}" {{ $user->hasRole($r->name) ? 'selected' : '' }}>{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Department</label>
                            <select name="department_id" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                                <option value="">-- None / General --</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $user->staffProfile?->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Designation</label>
                            <input type="text" name="designation" value="{{ $user->staffProfile?->designation }}" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Doctor Speciality</label>
                            <input type="text" name="speciality" value="{{ $user->staffProfile?->speciality }}" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Consultation Fee (₹)</label>
                            <input type="number" step="10" name="consultation_fee" value="{{ $user->staffProfile?->consultation_fee }}" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-slate-200 flex justify-end gap-3">
                        <a href="{{ route('users.index') }}" class="px-5 py-2.5 bg-slate-200 text-slate-700 hover:bg-slate-300 rounded-xl text-xs font-bold transition">Cancel</a>
                        <button type="submit" style="background-color: #059669; color: #ffffff;" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition-all hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Update User Account</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
