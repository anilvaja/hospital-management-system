<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('patient_code', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        }

        $patients = $query->orderBy('id', 'desc')->paginate(15);

        return view('reception.patients.index', compact('patients'));
    }

    public function create()
    {
        return view('reception.patients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|string|max:10',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'guardian_name' => 'nullable|string|max:100',
        ]);

        $count = Patient::withTrashed()->count() + 1;
        $validated['patient_code'] = sprintf('PT-%06d', $count);
        $validated['created_by'] = Auth::id();

        $patient = Patient::create($validated);

        return redirect()->route('patients.show', $patient->id)
            ->with('success', "Patient registered successfully! Patient Code: {$patient->patient_code}");
    }

    public function show(Patient $patient)
    {
        $patient->load([
            'opdVisits.doctor',
            'appointments.doctor',
            'admissions.doctor',
            'prescriptions.doctor',
            'invoices'
        ]);

        return view('reception.patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        return view('reception.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'blood_group' => 'nullable|string|max:10',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'guardian_name' => 'nullable|string|max:100',
        ]);

        $patient->update($validated);

        return redirect()->route('patients.show', $patient->id)->with('success', 'Patient updated successfully.');
    }
}
