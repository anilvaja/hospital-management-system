<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #059669; padding-bottom: 10px; margin-bottom: 20px; }
        .hospital-name { font-size: 20px; font-weight: bold; color: #065f46; }
        .hospital-info { font-size: 11px; color: #666; margin-top: 4px; }
        .inv-details { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .inv-details td { padding: 6px; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background-color: #059669; color: #ffffff; text-align: left; padding: 8px; font-size: 11px; text-transform: uppercase; }
        .items-table td { border-bottom: 1px solid #e5e7eb; padding: 8px; font-size: 12px; }
        .totals-table { width: 45%; float: right; border-collapse: collapse; margin-bottom: 20px; }
        .totals-table td { padding: 6px; text-align: right; }
        .totals-table tr.grand-total td { font-size: 14px; font-weight: bold; border-top: 2px solid #059669; border-bottom: 2px solid #059669; color: #065f46; }
        .clear { clear: both; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-partial { background: #fef3c7; color: #92400e; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-name">{{ $setting->hospital_name }}</div>
        <div class="hospital-info">{{ $setting->hospital_address }} | Phone: {{ $setting->hospital_phone }}</div>
    </div>

    <table class="inv-details">
        <tr>
            <td width="60%">
                <strong>BILLED TO:</strong><br>
                <span style="font-size: 15px; font-weight: bold;">{{ $invoice->patient->full_name }}</span><br>
                Patient Code: {{ $invoice->patient->patient_code }}<br>
                Phone: {{ $invoice->patient->phone }}<br>
                Address: {{ $invoice->patient->address }}
            </td>
            <td width="40%" style="text-align: right;">
                <h2 style="margin: 0; color: #059669;">INVOICE</h2>
                <strong>Invoice No:</strong> {{ $invoice->invoice_number }}<br>
                <strong>Date:</strong> {{ $invoice->created_at->format('d M Y') }}<br>
                <strong>Type:</strong> {{ strtoupper($invoice->invoice_type) }}<br>
                <strong>Status:</strong> <span class="badge badge-{{ $invoice->status }}">{{ strtoupper($invoice->status) }}</span>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Item / Service Description</th>
                <th style="text-align: center;">Qty</th>
                <th style="text-align: right;">Unit Price ({{ $setting->currency_symbol }})</th>
                <th style="text-align: right;">Amount ({{ $setting->currency_symbol }})</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->description }}</td>
                    <td style="text-align: center;">{{ $item->quantity }}</td>
                    <td style="text-align: right;">{{ $setting->currency_symbol }} {{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align: right;">{{ $setting->currency_symbol }} {{ number_format($item->amount, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals-table">
        <tr>
            <td>Subtotal:</td>
            <td>{{ $setting->currency_symbol }} {{ number_format($invoice->subtotal, 2) }}</td>
        </tr>
        @if($invoice->discount > 0)
        <tr>
            <td>Discount:</td>
            <td>- {{ $setting->currency_symbol }} {{ number_format($invoice->discount, 2) }}</td>
        </tr>
        @endif
        @if($invoice->tax > 0)
        <tr>
            <td>Tax ({{ $setting->tax_percentage }}%):</td>
            <td>+ {{ $setting->currency_symbol }} {{ number_format($invoice->tax, 2) }}</td>
        </tr>
        @endif
        <tr class="grand-total">
            <td>Total Amount:</td>
            <td>{{ $setting->currency_symbol }} {{ number_format($invoice->total_amount, 2) }}</td>
        </tr>
        <tr>
            <td>Paid Amount:</td>
            <td style="color: #059669; font-weight: bold;">{{ $setting->currency_symbol }} {{ number_format($invoice->paid_amount, 2) }}</td>
        </tr>
        <tr>
            <td>Balance Due:</td>
            <td style="color: #dc2626; font-weight: bold;">{{ $setting->currency_symbol }} {{ number_format($invoice->balance_due, 2) }}</td>
        </tr>
    </table>

    <div class="clear"></div>

    @if($invoice->payments->count() > 0)
        <h4 style="margin-bottom: 5px; color: #065f46;">Payment History</h4>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Payment Mode</th>
                    <th>Reference / Ref No</th>
                    <th style="text-align: right;">Amount Paid</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->payments as $pm)
                    <tr>
                        <td>{{ $pm->paid_at->format('d M Y h:i A') }}</td>
                        <td>{{ strtoupper($pm->mode) }}</td>
                        <td>{{ $pm->reference_no ?? '-' }}</td>
                        <td style="text-align: right;">{{ $setting->currency_symbol }} {{ number_format($pm->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div style="margin-top: 40px; text-align: center; font-size: 11px; color: #888;">
        Thank you for choosing {{ $setting->hospital_name }}. This is a computer-generated invoice.
    </div>
</body>
</html>
