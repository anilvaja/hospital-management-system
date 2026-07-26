<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Staff & User Management</h2>
                <p class="text-xs text-slate-500 font-medium">Manage hospital employee accounts, roles, and doctor profiles</p>
            </div>
            <a href="{{ route('users.create') }}" class="bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-slate-950 font-extrabold px-5 py-2.5 rounded-xl text-xs shadow-lg shadow-emerald-500/20 transition hover:scale-105">
                + Register New Staff User
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <form method="GET" action="{{ route('users.index') }}" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by staff name or email..." class="flex-1 rounded-xl border-slate-300 text-xs font-medium">
                    <select name="role" class="rounded-xl border-slate-300 text-xs font-medium">
                        <option value="">All Roles</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->name }}" {{ request('role') == $r->name ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-slate-900 text-white font-bold px-6 py-2 rounded-xl text-xs hover:bg-slate-800 transition">Filter Staff</button>
                </form>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                        <tr>
                            <th class="p-3.5 rounded-l-xl">Staff User Name</th>
                            <th class="p-3.5">Email / Login ID</th>
                            <th class="p-3.5">Assigned System Role</th>
                            <th class="p-3.5">Department</th>
                            <th class="p-3.5">Designation / Speciality</th>
                            <th class="p-3.5">Consultation Fee</th>
                            <th class="p-3.5 rounded-r-xl">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-3.5 font-bold text-slate-900">{{ $user->name }}</td>
                                <td class="p-3.5 text-slate-600 font-mono">{{ $user->email }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        {{ $user->getRoleNames()->first() ?? 'Staff' }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-slate-700 font-semibold">{{ $user->staffProfile->department->name ?? '-' }}</td>
                                <td class="p-3.5 text-slate-600">
                                    {{ $user->staffProfile->designation ?? '-' }}
                                    @if($user->staffProfile?->speciality)
                                        <span class="text-[10px] text-indigo-600 font-bold">({{ $user->staffProfile->speciality }})</span>
                                    @endif
                                </td>
                                <td class="p-3.5 font-bold text-emerald-700">
                                    @if($user->hasRole('Doctor'))
                                        ₹{{ number_format($user->staffProfile->consultation_fee ?? 0, 2) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="p-3.5">
                                    <a href="{{ route('users.edit', $user->id) }}" class="px-3 py-1 bg-indigo-100 text-indigo-700 font-bold rounded-lg hover:bg-indigo-200 transition">Edit User</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-8 text-center text-slate-400 font-medium">No staff users found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-slate-100">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
