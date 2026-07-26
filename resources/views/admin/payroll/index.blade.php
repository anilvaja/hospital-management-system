<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight">Hospital Payroll & Staff Salary Management</h2>
                <p class="text-xs text-slate-500 font-medium">Manage employee basic salaries, monthly payslips, allowances, and salary disbursements</p>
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
            <!-- Executive Payroll Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 border-t-4 border-indigo-600">
                    <div class="text-xs font-extrabold uppercase text-slate-400">Total Monthly Payroll Outflow</div>
                    <div class="text-3xl font-black text-indigo-950 mt-1">₹{{ number_format($totalMonthlyPayroll, 2) }}</div>
                    <div class="text-[11px] text-slate-500 mt-1">For {{ DateTime::createFromFormat('!m', $selectedMonth)->format('F') }} {{ $selectedYear }}</div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 border-t-4 border-emerald-500">
                    <div class="text-xs font-extrabold uppercase text-slate-400">Total Salaries Paid</div>
                    <div class="text-3xl font-black text-emerald-600 mt-1">₹{{ number_format($totalPaid, 2) }}</div>
                    <div class="text-[11px] text-slate-500 mt-1">Disbursed to Bank Accounts</div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 border-t-4 border-amber-500">
                    <div class="text-xs font-extrabold uppercase text-slate-400">Pending Outflow</div>
                    <div class="text-3xl font-black text-amber-600 mt-1">₹{{ number_format($totalPending, 2) }}</div>
                    <div class="text-[11px] text-slate-500 mt-1">Awaiting Salary Processing</div>
                </div>
            </div>

            <!-- Bulk Generate Payroll Form -->
            <div class="bg-white p-6 rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80">
                <h3 class="font-extrabold text-slate-900 text-base mb-4 flex items-center justify-between">
                    <span>Generate Monthly Payroll Slips</span>
                    <span class="text-xs font-normal text-slate-500">Super Admin Command</span>
                </h3>
                <form method="POST" action="{{ route('admin.payroll.generate-bulk') }}" class="flex flex-wrap gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Month</label>
                        <select name="month" class="rounded-xl border-slate-300 text-xs font-medium">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Year</label>
                        <select name="year" class="rounded-xl border-slate-300 text-xs font-medium">
                            @for($y=2024; $y<=2030; $y++)
                                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-emerald-600/20 transition hover:scale-105">
                        Generate All Staff Payslips ({{ DateTime::createFromFormat('!m', $selectedMonth)->format('F') }} {{ $selectedYear }})
                    </button>
                </form>
            </div>

            <!-- Employee Salary Structures Table -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                <div class="p-4 border-b border-slate-100 bg-slate-900 text-white flex justify-between items-center">
                    <h3 class="font-extrabold text-sm">Staff Employee Salary Structures</h3>
                    <span class="text-xs text-slate-300">Set Basic Salary, HRA, Allowances & Fixed Deductions</span>
                </div>
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider text-[10px] font-bold">
                        <tr>
                            <th class="p-3.5">Staff Member</th>
                            <th class="p-3.5">Role / Dept</th>
                            <th class="p-3.5">Basic Salary (₹)</th>
                            <th class="p-3.5">HRA (20%)</th>
                            <th class="p-3.5">Allowances (₹)</th>
                            <th class="p-3.5">Deductions (₹)</th>
                            <th class="p-3.5">Net Monthly Salary</th>
                            <th class="p-3.5">Update Salary Structure</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($staffUsers as $staff)
                            @php
                                $struct = $staff->salaryStructure;
                                $basic = $struct ? $struct->basic : 25000.00;
                                $hra = $struct ? $struct->hra : ($basic * 0.20);
                                $allowances = $struct ? $struct->allowances : 2000.00;
                                $deductions = $struct ? $struct->deductions_fixed : 1500.00;
                                $net = max(0, $basic + $hra + $allowances - $deductions);
                            @endphp
                            <tr class="hover:bg-slate-50">
                                <td class="p-3.5 font-bold text-slate-900">{{ $staff->name }}<br><span class="text-[10px] font-normal text-slate-400">{{ $staff->email }}</span></td>
                                <td class="p-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800">
                                        {{ $staff->getRoleNames()->first() ?? 'Staff' }}
                                    </span>
                                </td>
                                <td class="p-3.5 font-bold text-slate-900">₹{{ number_format($basic, 2) }}</td>
                                <td class="p-3.5 text-slate-600">₹{{ number_format($hra, 2) }}</td>
                                <td class="p-3.5 text-slate-600">₹{{ number_format($allowances, 2) }}</td>
                                <td class="p-3.5 text-rose-600">- ₹{{ number_format($deductions, 2) }}</td>
                                <td class="p-3.5 font-extrabold text-emerald-700 text-sm">₹{{ number_format($net, 2) }}</td>
                                <td class="p-3.5">
                                    <form method="POST" action="{{ route('admin.payroll.update-structure', $staff->id) }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="number" name="basic" value="{{ $basic }}" step="500" class="w-24 rounded-lg border-slate-300 text-xs py-1" placeholder="Basic">
                                        <input type="number" name="allowances" value="{{ $allowances }}" step="100" class="w-20 rounded-lg border-slate-300 text-xs py-1" placeholder="Allow">
                                        <input type="number" name="deductions_fixed" value="{{ $deductions }}" step="100" class="w-20 rounded-lg border-slate-300 text-xs py-1" placeholder="Deduct">
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-lg shadow-sm shrink-0">Save Structure</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Monthly Generated Payslips Table -->
            @if(count($payslips) > 0)
                <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-200/80 overflow-hidden">
                    <div class="p-4 border-b border-slate-100 bg-slate-900 text-white flex justify-between items-center">
                        <h3 class="font-extrabold text-sm">Payslips for {{ DateTime::createFromFormat('!m', $selectedMonth)->format('F') }} {{ $selectedYear }}</h3>
                        <span class="text-xs text-slate-300">{{ count($payslips) }} Employee Payslips Generated</span>
                    </div>
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider text-[10px] font-bold">
                            <tr>
                                <th class="p-3.5">Employee</th>
                                <th class="p-3.5">Month/Year</th>
                                <th class="p-3.5">Basic</th>
                                <th class="p-3.5">Allowances</th>
                                <th class="p-3.5">Deductions</th>
                                <th class="p-3.5">Net Pay</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @foreach($payslips as $ps)
                                <tr class="hover:bg-slate-50">
                                    <td class="p-3.5 font-bold text-slate-900">{{ $ps->staff->name }}</td>
                                    <td class="p-3.5 text-slate-700">{{ DateTime::createFromFormat('!m', $ps->month)->format('M') }} {{ $ps->year }}</td>
                                    <td class="p-3.5 font-semibold">₹{{ number_format($ps->basic, 2) }}</td>
                                    <td class="p-3.5 text-slate-600">₹{{ number_format($ps->allowances, 2) }}</td>
                                    <td class="p-3.5 text-rose-600">- ₹{{ number_format($ps->deductions, 2) }}</td>
                                    <td class="p-3.5 font-black text-emerald-700 text-sm">₹{{ number_format($ps->net_pay, 2) }}</td>
                                    <td class="p-3.5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $ps->status === 'paid' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                                            {{ $ps->status }}
                                        </span>
                                    </td>
                                    <td class="p-3.5 flex items-center gap-2">
                                        @if($ps->status !== 'paid')
                                            <form method="POST" action="{{ route('admin.payroll.mark-paid', $ps->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg font-bold text-[10px] hover:bg-emerald-700">Disburse & Mark Paid</button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.payroll.download-pdf', $ps->id) }}" class="px-2.5 py-1 bg-slate-800 text-white rounded-lg font-bold text-[10px] hover:bg-slate-900 flex items-center gap-1">
                                            Download PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
