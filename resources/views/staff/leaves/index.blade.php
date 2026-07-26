<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Staff & Doctor Leave Management</h2>
                <p class="text-xs text-slate-500 font-medium">Submit leave applications or manage approvals (Admin / Super Admin)</p>
            </div>
            @if(session('success'))
                <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs px-4 py-2 rounded-xl font-bold">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Apply for Leave Form -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4 flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Apply for New Leave
                </h3>
                <form method="POST" action="{{ route('staff.leaves.store') }}">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Leave Type *</label>
                            <select name="leave_type_id" class="w-full rounded-xl border-slate-300 text-xs font-medium">
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }} (Max {{ $type->max_days_per_year }} days)</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Start Date *</label>
                            <input type="date" name="start_date" required class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">End Date *</label>
                            <input type="date" name="end_date" required class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Reason for Leave *</label>
                            <input type="text" name="reason" placeholder="Personal / Medical leave..." required class="w-full rounded-xl border-slate-300 text-xs font-medium">
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex justify-end">
                        <button type="submit" style="background-color: #059669; color: #ffffff;" class="px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-emerald-600/30 transition-all hover:scale-105 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            <span>Submit Leave Application</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Staff Leave Applications Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-900 text-white">
                    <h3 class="font-extrabold text-sm">Staff Leave Applications</h3>
                    <span class="text-[10px] text-slate-300 font-medium">Managed by Super Admin / Admin</span>
                </div>
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider text-[10px] font-bold">
                        <tr>
                            <th class="p-3.5">Staff Member</th>
                            <th class="p-3.5">Leave Type</th>
                            <th class="p-3.5">Start Date</th>
                            <th class="p-3.5">End Date</th>
                            <th class="p-3.5">Reason</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5">Action & Revert Options</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($leaveRequests as $lr)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3.5 font-bold text-slate-900">{{ $lr->staff->name }}</td>
                                <td class="p-3.5 font-semibold text-indigo-700">{{ $lr->leaveType->name ?? 'Casual Leave' }}</td>
                                <td class="p-3.5 text-slate-700">{{ $lr->start_date->format('d M Y') }}</td>
                                <td class="p-3.5 text-slate-700">{{ $lr->end_date->format('d M Y') }}</td>
                                <td class="p-3.5 text-slate-600">{{ $lr->reason }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $lr->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($lr->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $lr->status }}
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    @if(Auth::user()->hasRole(['Super Admin', 'Admin']) || Auth::user()->hasPermissionTo('leaves.approve'))
                                        <div class="flex items-center gap-1">
                                            @if($lr->status !== 'approved')
                                                <form method="POST" action="{{ route('staff.leaves.status', $lr->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="staff">
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-[10px] font-bold hover:bg-emerald-700">Approve</button>
                                                </form>
                                            @endif

                                            @if($lr->status !== 'rejected')
                                                <form method="POST" action="{{ route('staff.leaves.status', $lr->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="staff">
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg text-[10px] font-bold hover:bg-rose-700">Reject</button>
                                                </form>
                                            @endif

                                            @if($lr->status !== 'pending')
                                                <form method="POST" action="{{ route('staff.leaves.status', $lr->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="staff">
                                                    <input type="hidden" name="status" value="pending">
                                                    <button type="submit" class="px-2.5 py-1 bg-slate-700 text-white rounded-lg text-[10px] font-bold hover:bg-slate-800" title="Revert decision back to pending">Revert</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="p-6 text-center text-slate-400 font-medium">No staff leave applications recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Doctor Leave Applications Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-900 text-white">
                    <h3 class="font-extrabold text-sm">Doctor Leave Applications (Auto Reschedules Appointments)</h3>
                    <span class="text-[10px] text-teal-300 font-medium">Super Admin / Admin Approval Required</span>
                </div>
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider text-[10px] font-bold">
                        <tr>
                            <th class="p-3.5">Doctor Name</th>
                            <th class="p-3.5">Start Date</th>
                            <th class="p-3.5">End Date</th>
                            <th class="p-3.5">Reason</th>
                            <th class="p-3.5">Status</th>
                            <th class="p-3.5">Action & Revert Options</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($doctorLeaves as $dl)
                            <tr class="hover:bg-slate-50">
                                <td class="p-3.5 font-bold text-slate-900">{{ $dl->doctor->name }}</td>
                                <td class="p-3.5 text-slate-700">{{ $dl->start_date->format('d M Y') }}</td>
                                <td class="p-3.5 text-slate-700">{{ $dl->end_date->format('d M Y') }}</td>
                                <td class="p-3.5 text-slate-600">{{ $dl->reason }}</td>
                                <td class="p-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $dl->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($dl->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ $dl->status }}
                                    </span>
                                </td>
                                <td class="p-3.5">
                                    @if(Auth::user()->hasRole(['Super Admin', 'Admin']) || Auth::user()->hasPermissionTo('leaves.approve'))
                                        <div class="flex items-center gap-1">
                                            @if($dl->status !== 'approved')
                                                <form method="POST" action="{{ route('staff.leaves.status', $dl->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="doctor">
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-[10px] font-bold hover:bg-emerald-700">Approve</button>
                                                </form>
                                            @endif

                                            @if($dl->status !== 'rejected')
                                                <form method="POST" action="{{ route('staff.leaves.status', $dl->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="doctor">
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white rounded-lg text-[10px] font-bold hover:bg-rose-700">Reject</button>
                                                </form>
                                            @endif

                                            @if($dl->status !== 'pending')
                                                <form method="POST" action="{{ route('staff.leaves.status', $dl->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="type" value="doctor">
                                                    <input type="hidden" name="status" value="pending">
                                                    <button type="submit" class="px-2.5 py-1 bg-slate-700 text-white rounded-lg text-[10px] font-bold hover:bg-slate-800" title="Revert decision back to pending">Revert</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-6 text-center text-slate-400 font-medium">No doctor leave applications recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
