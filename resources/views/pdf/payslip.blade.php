<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payslip->staff->name }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; color: #1e293b; margin: 0; padding: 20px; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .hospital-name { font-size: 20px; font-weight: bold; color: #0f172a; }
        .payslip-title { font-size: 14px; font-weight: bold; margin-top: 5px; color: #059669; text-transform: uppercase; }
        .info-grid { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .info-grid td { padding: 6px 10px; border: 1px solid #e2e8f0; }
        .label { font-weight: bold; color: #475569; background-color: #f8fafc; }
        .table-salary { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-salary th, .table-salary td { border: 1px solid #cbd5e1; padding: 8px 12px; text-align: left; }
        .table-salary th { background-color: #0f172a; color: #ffffff; text-transform: uppercase; font-size: 10px; }
        .text-right { text-align: right; }
        .net-pay-box { background-color: #f0fdf4; border: 2px solid #059669; padding: 12px; text-align: right; font-size: 15px; font-weight: bold; color: #065f46; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-name">{{ $settings->hospital_name ?? 'Bharda Hospital' }}</div>
        <div style="font-size: 10px; color: #64748b;">{{ $settings->hospital_address ?? 'Pipaliya Nagar, State Highway 31, Keshod, Junagadh - 362220, Gujarat' }} | Phone: {{ $settings->hospital_phone ?? '+91 98250 11111' }}</div>
        <div class="payslip-title">Official Employee Payslip ({{ DateTime::createFromFormat('!m', $payslip->month)->format('F') }} {{ $payslip->year }})</div>
    </div>

    <table class="info-grid">
        <tr>
            <td class="label">Employee Name:</td>
            <td>{{ $payslip->staff->name }}</td>
            <td class="label">Employee ID / Email:</td>
            <td>{{ $payslip->staff->email }}</td>
        </tr>
        <tr>
            <td class="label">System Role:</td>
            <td>{{ $payslip->staff->getRoleNames()->first() ?? 'Staff' }}</td>
            <td class="label">Department:</td>
            <td>{{ $payslip->staff->staffProfile->department->name ?? 'General Hospital Staff' }}</td>
        </tr>
        <tr>
            <td class="label">Designation:</td>
            <td>{{ $payslip->staff->staffProfile->designation ?? 'Employee' }}</td>
            <td class="label">Payment Status:</td>
            <td><strong style="color: {{ $payslip->status === 'paid' ? '#059669' : '#d97706' }};">{{ strtoupper($payslip->status) }}</strong></td>
        </tr>
    </table>

    <table class="table-salary">
        <thead>
            <tr>
                <th>Earnings & Component Description</th>
                <th class="text-right">Amount (₹)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Basic Salary</td>
                <td class="text-right">₹ {{ number_format($payslip->basic, 2) }}</td>
            </tr>
            <tr>
                <td>House Rent Allowance (HRA) & Special Allowances</td>
                <td class="text-right">₹ {{ number_format($payslip->allowances, 2) }}</td>
            </tr>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td>Gross Monthly Salary</td>
                <td class="text-right">₹ {{ number_format($payslip->basic + $payslip->allowances, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #dc2626;">Fixed Deductions & Tax / PF</td>
                <td class="text-right" style="color: #dc2626;">- ₹ {{ number_format($payslip->deductions, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="net-pay-box">
        NET PAYABLE AMOUNT: ₹ {{ number_format($payslip->net_pay, 2) }}
    </div>

    <div style="margin-top: 40px; font-size: 10px; color: #94a3b8; text-align: center;">
        This is a computer-generated salary payslip issued by {{ $settings->hospital_name ?? 'Bharda Hospital' }}.
    </div>
</body>
</html>
