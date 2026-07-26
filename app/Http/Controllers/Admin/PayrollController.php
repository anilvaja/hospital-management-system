<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payslip;
use App\Models\SalaryStructure;
use App\Models\Setting;
use App\Models\User;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->input('month', now()->month);
        $selectedYear = $request->input('year', now()->year);

        // Fetch staff users (excluding Patients)
        $staffUsers = User::whereDoesntHave('roles', function ($q) {
            $q->where('name', 'Patient');
        })->with(['roles', 'salaryStructure', 'staffProfile.department'])->orderBy('name', 'asc')->get();

        // Payslips for selected month/year
        $payslips = Payslip::with(['staff.roles', 'staff.staffProfile.department'])
            ->where('month', $selectedMonth)
            ->where('year', $selectedYear)
            ->get();

        $totalMonthlyPayroll = $payslips->sum('net_pay');
        $totalPaid = $payslips->where('status', 'paid')->sum('net_pay');
        $totalPending = $totalMonthlyPayroll - $totalPaid;

        return view('admin.payroll.index', compact(
            'staffUsers',
            'payslips',
            'selectedMonth',
            'selectedYear',
            'totalMonthlyPayroll',
            'totalPaid',
            'totalPending'
        ));
    }

    public function updateStructure(Request $request, User $user)
    {
        $validated = $request->validate([
            'basic' => 'required|numeric|min:0',
            'hra' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions_fixed' => 'nullable|numeric|min:0',
        ]);

        $structure = SalaryStructure::updateOrCreate(
            ['staff_id' => $user->id],
            [
                'basic' => $validated['basic'],
                'hra' => $validated['hra'] ?? 0.00,
                'allowances' => $validated['allowances'] ?? 0.00,
                'deductions_fixed' => $validated['deductions_fixed'] ?? 0.00,
                'effective_from' => now()->toDateString(),
            ]
        );

        ActivityLogger::log("Updated salary structure for employee {$user->name} (Basic: ₹{$structure->basic})", $structure, $validated, 'updated');

        return back()->with('success', "Salary structure for '{$user->name}' updated successfully.");
    }

    public function generateBulkPayroll(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2024|max:2035',
        ]);

        $month = $validated['month'];
        $year = $validated['year'];

        $staffUsers = User::whereDoesntHave('roles', function ($q) {
            $q->where('name', 'Patient');
        })->with('salaryStructure')->get();

        $generatedCount = 0;

        foreach ($staffUsers as $staff) {
            $structure = $staff->salaryStructure;

            // Default basic salary if structure not set yet
            $basic = $structure ? $structure->basic : 25000.00;
            $hra = $structure ? $structure->hra : ($basic * 0.20);
            $allowances = $structure ? $structure->allowances : 2000.00;
            $totalAllowances = $hra + $allowances;
            $deductions = $structure ? $structure->deductions_fixed : 1500.00;
            $netPay = max(0, $basic + $totalAllowances - $deductions);

            Payslip::updateOrCreate(
                [
                    'staff_id' => $staff->id,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'basic' => $basic,
                    'allowances' => $totalAllowances,
                    'deductions' => $deductions,
                    'leaves_deducted_amount' => 0.00,
                    'net_pay' => $netPay,
                    'generated_at' => now(),
                    'status' => 'draft',
                ]
            );

            $generatedCount++;
        }

        ActivityLogger::log("Bulk generated monthly payroll for {$month}/{$year} for {$generatedCount} employees", null, $validated, 'created');

        return back()->with('success', "Successfully generated monthly payroll slips for {$generatedCount} staff members for {$month}/{$year}.");
    }

    public function markPaid(Request $request, Payslip $payslip)
    {
        $payslip->update([
            'status' => 'paid',
        ]);

        ActivityLogger::log("Marked Payslip #{$payslip->id} for {$payslip->staff->name} as PAID (₹{$payslip->net_pay})", $payslip, [], 'updated');

        return back()->with('success', "Payslip for '{$payslip->staff->name}' marked as PAID.");
    }

    public function downloadPayslipPdf(Payslip $payslip)
    {
        $payslip->load(['staff.roles', 'staff.staffProfile.department']);
        $settings = Setting::find(1);

        $pdf = Pdf::loadView('pdf.payslip', compact('payslip', 'settings'));
        return $pdf->download("Payslip_{$payslip->staff->name}_{$payslip->month}_{$payslip->year}.pdf");
    }
}
