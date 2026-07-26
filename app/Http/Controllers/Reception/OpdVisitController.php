<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\StaffProfile;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OpdVisitController extends Controller
{
    protected BillingService $billingService;

    public function __construct(BillingService $billingService)
    {
        $this->billingService = $billingService;
    }

    public function index(Request $request)
    {
        $today = now()->toDateString();
        $query = OpdVisit::with(['patient', 'doctor.staffProfile.department'])
            ->whereDate('visit_date', $today);

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->input('doctor_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $visits = $query->orderBy('token_number', 'asc')->get();
        $doctors = User::role('Doctor')->with('staffProfile')->get();

        return view('reception.opd.index', compact('visits', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = User::role('Doctor')->with('staffProfile.department')->get();
        $departments = Department::where('is_active', true)->get();

        return view('reception.opd.create', compact('patients', 'doctors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'chief_complaint' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'pulse_rate' => 'nullable|numeric',
            'temperature' => 'nullable|numeric',
            'weight_kg' => 'nullable|numeric',
        ]);

        $doctor = User::findOrFail($validated['doctor_id']);
        $fee = $doctor->staffProfile?->consultation_fee ?? 300.00;
        $departmentId = $doctor->staffProfile?->department_id;
        $today = now()->toDateString();

        // Calculate daily token number per doctor
        $latestToken = OpdVisit::where('doctor_id', $doctor->id)
            ->whereDate('visit_date', $today)
            ->max('token_number') ?? 0;

        $tokenNumber = $latestToken + 1;

        $vitalsSnapshot = [
            'blood_pressure' => $validated['blood_pressure'] ?? null,
            'pulse_rate' => $validated['pulse_rate'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'weight_kg' => $validated['weight_kg'] ?? null,
        ];

        $opdVisit = OpdVisit::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $doctor->id,
            'department_id' => $departmentId,
            'visit_date' => $today,
            'token_number' => $tokenNumber,
            'chief_complaint' => $validated['chief_complaint'] ?? null,
            'vitals_snapshot' => $vitalsSnapshot,
            'status' => 'waiting',
            'consultation_fee' => $fee,
            'created_by' => Auth::id(),
        ]);

        // Auto-generate OPD Invoice
        $invoice = $this->billingService->createInvoice([
            'patient_id' => $opdVisit->patient_id,
            'invoice_type' => 'opd',
            'opd_visit_id' => $opdVisit->id,
            'discount' => 0,
            'tax' => round($fee * 0.18, 2),
        ], [
            [
                'description' => "OPD Consultation Fee - {$doctor->name} (Token #{$tokenNumber})",
                'quantity' => 1,
                'unit_price' => $fee,
            ]
        ], Auth::id());

        return redirect()->route('opd.index')
            ->with('success', "OPD Token #{$tokenNumber} generated for {$doctor->name}. Invoice #{$invoice->invoice_number} created.");
    }
}
