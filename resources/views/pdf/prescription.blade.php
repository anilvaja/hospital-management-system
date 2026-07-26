<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prescription - {{ $prescription->id }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 20px; }
        .hospital-name { font-size: 20px; font-weight: bold; color: #1e3a8a; }
        .hospital-info { font-size: 11px; color: #666; margin-top: 4px; }
        .doc-patient-box { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .doc-patient-box td { padding: 6px; vertical-align: top; border: 1px solid #e5e7eb; }
        .box-header { font-weight: bold; background-color: #f3f4f6; color: #1f2937; }
        .rx-symbol { font-size: 26px; font-weight: bold; color: #2563eb; margin-bottom: 10px; font-family: 'DejaVu Sans', sans-serif; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th { background-color: #2563eb; color: #ffffff; text-align: left; padding: 8px; font-size: 11px; text-transform: uppercase; }
        .items-table td { border-bottom: 1px solid #e5e7eb; padding: 8px; font-size: 12px; }
        .section-title { font-size: 14px; font-weight: bold; color: #1e3a8a; margin-top: 15px; margin-bottom: 5px; }
        .footer { margin-top: 40px; border-top: 1px solid #e5e7eb; padding-top: 10px; text-align: right; }
        .signature-box { display: inline-block; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-name">{{ $setting->hospital_name }}</div>
        <div class="hospital-info">{{ $setting->hospital_address }} | Phone: {{ $setting->hospital_phone }} | Email: {{ $setting->hospital_email }}</div>
    </div>

    <table class="doc-patient-box">
        <tr>
            <td width="50%">
                <div class="box-header">DOCTOR INFORMATION</div>
                <strong>{{ $prescription->doctor->name }}</strong><br>
                {{ $prescription->doctor->staffProfile->speciality ?? 'Specialist' }}<br>
                {{ $prescription->doctor->staffProfile->qualification ?? '' }}<br>
                Reg No: {{ $prescription->doctor->staffProfile->registration_no ?? 'N/A' }}
            </td>
            <td width="50%">
                <div class="box-header">PATIENT DETAILS</div>
                <strong>{{ $prescription->patient->full_name }}</strong> (Code: {{ $prescription->patient->patient_code }})<br>
                Age/Gender: {{ \Carbon\Carbon::parse($prescription->patient->dob)->age }} Yrs / {{ ucfirst($prescription->patient->gender) }}<br>
                Phone: {{ $prescription->patient->phone }}<br>
                Date: {{ $prescription->created_at->format('d M Y, h:i A') }}
            </td>
        </tr>
    </table>

    @if($prescription->diagnosis_notes)
        <div class="section-title">Clinical Diagnosis & Complaints</div>
        <p style="background: #f9fafb; padding: 10px; border: 1px solid #f3f4f6; margin-top: 0;">{{ $prescription->diagnosis_notes }}</p>
    @endif

    <div class="rx-symbol">Rx</div>

    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Medicine Name</th>
                <th>Dosage</th>
                <th>Duration</th>
                <th>Instructions</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $item->medicine->name }}</strong><br><small>{{ $item->medicine->generic_name }}</small></td>
                    <td>{{ $item->dosage }}</td>
                    <td>{{ $item->duration_days }} Days</td>
                    <td>{{ $item->instructions ?? '-' }}</td>
                    <td>{{ $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($prescription->advice)
        <div class="section-title">Advice / Instructions</div>
        <p style="background: #eff6ff; padding: 10px; border-left: 3px solid #2563eb; margin-top: 0;">{{ $prescription->advice }}</p>
    @endif

    @if($prescription->follow_up_date)
        <p><strong>Follow-up Date:</strong> {{ \Carbon\Carbon::parse($prescription->follow_up_date)->format('d M Y') }}</p>
    @endif

    <div class="footer">
        <div class="signature-box">
            <br><br>
            ______________________________<br>
            <strong>{{ $prescription->doctor->name }}</strong><br>
            Authorized Medical Officer
        </div>
    </div>
</body>
</html>
