<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Discharge Summary - {{ $admission->admission_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { border-bottom: 2px solid #7c3aed; padding-bottom: 10px; margin-bottom: 15px; }
        .hospital-name { font-size: 20px; font-weight: bold; color: #5b21b6; }
        .hospital-info { font-size: 11px; color: #666; margin-top: 4px; }
        .box { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
        .box td { padding: 6px; vertical-align: top; border: 1px solid #e5e7eb; }
        .box-header { font-weight: bold; background-color: #f3e8ff; color: #5b21b6; padding: 4px; font-size: 11px; }
        .section-header { font-size: 13px; font-weight: bold; color: #5b21b6; border-bottom: 1px solid #7c3aed; padding-bottom: 3px; margin-top: 15px; margin-bottom: 8px; }
        .footer { margin-top: 40px; border-top: 1px solid #e5e7eb; pt-10px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="hospital-name">{{ $setting->hospital_name }}</div>
        <div class="hospital-info">{{ $setting->hospital_address }} | Phone: {{ $setting->hospital_phone }}</div>
    </div>

    <h2 style="text-align: center; color: #5b21b6; margin-top: 0;">CONSOLIDATED DISCHARGE SUMMARY</h2>

    <table class="box">
        <tr>
            <td width="50%">
                <div class="box-header">PATIENT DETAILS</div>
                <strong>Name:</strong> {{ $admission->patient->full_name }}<br>
                <strong>Code:</strong> {{ $admission->patient->patient_code }}<br>
                <strong>Age/Gender:</strong> {{ \Carbon\Carbon::parse($admission->patient->dob)->age }} Yrs / {{ ucfirst($admission->patient->gender) }}<br>
                <strong>Phone:</strong> {{ $admission->patient->phone }}
            </td>
            <td width="50%">
                <div class="box-header">HOSPITALIZATION DETAILS</div>
                <strong>Admission No:</strong> {{ $admission->admission_number }}<br>
                <strong>Admission Date:</strong> {{ $admission->admission_date->format('d M Y h:i A') }}<br>
                <strong>Discharge Date:</strong> {{ $admission->dischargeSummary?->discharge_date ? $admission->dischargeSummary->discharge_date->format('d M Y h:i A') : 'N/A' }}<br>
                <strong>Attending Doctor:</strong> {{ $admission->doctor->name }}
            </td>
        </tr>
    </table>

    <div class="section-header">1. FINAL DIAGNOSIS</div>
    <p>{{ $admission->dischargeSummary?->final_diagnosis ?? $admission->diagnosis ?? 'N/A' }}</p>

    <div class="section-header">2. ADMISSION REASON & CLINICAL HISTORY</div>
    <p>{{ $admission->admission_reason ?? 'N/A' }}</p>

    <div class="section-header">3. TREATMENT GIVEN & PROCEDURES DONE</div>
    <p>{{ $admission->dischargeSummary?->treatment_summary ?? 'Conservative medical management provided.' }}</p>
    @if($admission->dischargeSummary?->procedures_done)
        <p><strong>Procedures:</strong> {{ $admission->dischargeSummary->procedures_done }}</p>
    @endif

    <div class="section-header">4. CONDITION AT DISCHARGE</div>
    <p><strong>Status:</strong> {{ $admission->dischargeSummary?->condition_on_discharge ?? 'Stable' }}</p>

    <div class="section-header">5. FOLLOW-UP INSTRUCTIONS & ADVICE</div>
    <p>{{ $admission->dischargeSummary?->follow_up_instructions ?? 'Follow up in OPD after 7 days.' }}</p>

    <div class="footer">
        <br><br>
        ______________________________<br>
        <strong>{{ $admission->doctor->name }}</strong><br>
        Attending Physician Signature
    </div>
</body>
</html>
