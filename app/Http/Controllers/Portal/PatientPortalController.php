<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Services\SlotGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientPortalController extends Controller
{
    protected SlotGeneratorService $slotService;

    public function __construct(SlotGeneratorService $slotService)
    {
        $this->slotService = $slotService;
    }

    public function dashboard()
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (!$patient) {
            // Fallback for demo: link to patient PT-000101
            $patient = Patient::first();
        }

        $patient->load([
            'opdVisits.doctor',
            'appointments.doctor',
            'admissions.doctor',
            'prescriptions.doctor',
            'invoices'
        ]);

        return view('portal.dashboard', compact('patient'));
    }

    public function bookAppointmentForm()
    {
        $doctors = User::role('Doctor')->with('staffProfile.department')->get();
        return view('portal.book_appointment', compact('doctors'));
    }

    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'slot_start_time' => 'required|string',
            'slot_end_time' => 'required|string',
            'reason' => 'nullable|string',
        ]);

        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first() ?? Patient::first();

        // Prevent same patient from booking multiple active appointments on the same date
        $patientExisting = Appointment::where('patient_id', $patient->id)
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->whereIn('status', ['booked', 'confirmed'])
            ->exists();

        if ($patientExisting) {
            return back()->withInput()->with('error', 'You already have an active appointment scheduled on this date.');
        }

        $doctor = User::findOrFail($validated['doctor_id']);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'department_id' => $doctor->staffProfile?->department_id,
            'appointment_date' => $validated['appointment_date'],
            'slot_start_time' => $validated['slot_start_time'],
            'slot_end_time' => $validated['slot_end_time'],
            'status' => 'booked',
            'booking_source' => 'online',
            'reason' => $validated['reason'] ?? null,
            'created_by' => $user->id,
        ]);

        return redirect()->route('portal.dashboard')
            ->with('success', "Appointment requested online for {$appointment->appointment_date->format('d M Y')} at {$appointment->slot_start_time}!");
    }
}
