<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\Patient;
use App\Models\User;
use App\Services\SlotGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    protected SlotGeneratorService $slotService;

    public function __construct(SlotGeneratorService $slotService)
    {
        $this->slotService = $slotService;
    }

    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor.staffProfile.department']);

        if ($request->filled('date')) {
            $query->whereDate('appointment_date', $request->input('date'));
        } else {
            $query->whereDate('appointment_date', '>=', now()->toDateString());
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->input('doctor_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $appointments = $query->orderBy('appointment_date', 'asc')->orderBy('slot_start_time', 'asc')->paginate(15);
        $doctors = User::role('Doctor')->with('staffProfile')->get();

        return view('reception.appointments.index', compact('appointments', 'doctors'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = User::role('Doctor')->with('staffProfile.department')->get();

        return view('reception.appointments.create', compact('patients', 'doctors'));
    }

    public function fetchSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'patient_id' => 'nullable|exists:patients,id',
        ]);

        if ($request->filled('patient_id')) {
            $hasPatientAppointment = Appointment::where('patient_id', $request->input('patient_id'))
                ->whereDate('appointment_date', $request->input('date'))
                ->whereIn('status', ['booked', 'confirmed'])
                ->exists();

            if ($hasPatientAppointment) {
                return response()->json([
                    'slots' => [],
                    'is_empty' => true,
                    'message' => 'This patient already has an active appointment scheduled on this date.',
                ]);
            }
        }

        $slots = $this->slotService->availableSlots($request->input('doctor_id'), $request->input('date'));

        return response()->json([
            'slots' => $slots,
            'is_empty' => empty($slots),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'slot_start_time' => 'required|string',
            'slot_end_time' => 'required|string',
            'reason' => 'nullable|string',
            'booking_source' => 'nullable|in:front_desk,online,phone',
        ]);

        // Prevent same patient from booking multiple active appointments on the same date
        $patientExisting = Appointment::where('patient_id', $validated['patient_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->whereIn('status', ['booked', 'confirmed'])
            ->exists();

        if ($patientExisting) {
            return back()->withInput()->with('error', 'This patient already has an active appointment scheduled on this date.');
        }

        $doctor = User::findOrFail($validated['doctor_id']);
        $departmentId = $doctor->staffProfile?->department_id;

        // Check unique constraint & slot availability
        $existing = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('slot_start_time', $validated['slot_start_time'])
            ->whereIn('status', ['booked', 'confirmed'])
            ->exists();

        if ($existing) {
            return back()->withInput()->with('error', 'Selected slot is no longer available. Please choose another slot.');
        }

        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $doctor->id,
            'department_id' => $departmentId,
            'appointment_date' => $validated['appointment_date'],
            'slot_start_time' => $validated['slot_start_time'],
            'slot_end_time' => $validated['slot_end_time'],
            'status' => 'booked',
            'booking_source' => $validated['booking_source'] ?? 'front_desk',
            'reason' => $validated['reason'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('appointments.index')
            ->with('success', "Appointment booked successfully for {$appointment->appointment_date->format('d M Y')} at {$appointment->slot_start_time}.");
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:booked,confirmed,completed,cancelled,no_show,needs_reschedule',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return back()->with('success', "Appointment status updated to {$appointment->status}.");
    }
}
