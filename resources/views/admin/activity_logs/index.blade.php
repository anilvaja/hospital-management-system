<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">System Audit Trail & History Log</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <form method="GET" action="{{ route('admin.activity-logs') }}" class="flex gap-4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by activity description or user name..." class="flex-1 rounded-xl border-slate-300 text-xs font-medium">
                    <button type="submit" class="bg-slate-900 text-white font-bold px-6 py-2 rounded-xl text-xs hover:bg-slate-800 transition">Filter Audit Logs</button>
                </form>
            </div>

            <!-- Activity Logs Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-900 text-slate-200 uppercase tracking-wider text-[10px] font-bold">
                        <tr>
                            <th class="p-3.5 rounded-l-xl">Timestamp</th>
                            <th class="p-3.5">User (Causer)</th>
                            <th class="p-3.5">Event Type</th>
                            <th class="p-3.5">Activity Description</th>
                            <th class="p-3.5 rounded-r-xl">Recorded Properties / Changes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($activities as $act)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-3.5 text-slate-500 font-mono text-[11px]">{{ $act->created_at->format('d M Y, h:i:s A') }}</td>
                                <td class="p-3.5 font-bold text-slate-900">{{ $act->causer?->name ?? 'System' }}</td>
                                <td class="p-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $act->event === 'created' ? 'bg-emerald-100 text-emerald-800' : ($act->event === 'deleted' ? 'bg-rose-100 text-rose-800' : 'bg-indigo-100 text-indigo-800') }}">
                                        {{ $act->event ?? 'logged' }}
                                    </span>
                                </td>
                                <td class="p-3.5 font-semibold text-slate-800">{{ $act->description }}</td>
                                <td class="p-3.5 text-slate-600 font-mono text-[10px]">
                                    @if($act->properties && count($act->properties) > 0)
                                        <pre class="bg-slate-50 p-2 rounded border border-slate-200 overflow-x-auto max-w-md">{{ json_encode($act->properties, JSON_PRETTY_PRINT) }}</pre>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-slate-400 font-medium">No audit activity logs recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4 border-t border-slate-100">
                    {{ $activities->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
