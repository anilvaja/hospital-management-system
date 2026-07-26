<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function index()
    {
        $doctorId = Auth::id();
        $today = now()->toDateString();

        $queueVisits = OpdVisit::with(['patient'])
            ->where('doctor_id', $doctorId)
            ->whereDate('visit_date', $today)
            ->whereIn('status', ['waiting', 'in_consultation'])
            ->orderBy('token_number', 'asc')
            ->get();

        $completedToday = OpdVisit::with(['patient', 'prescription'])
            ->where('doctor_id', $doctorId)
            ->whereDate('visit_date', $today)
            ->where('status', 'completed')
            ->orderBy('token_number', 'asc')
            ->get();

        return view('doctor.consultation.index', compact('queueVisits', 'completedToday'));
    }

    public function consult(OpdVisit $visit)
    {
        $visit->load(['patient.opdVisits', 'patient.prescriptions.items.medicine', 'patient.admissions']);
        $visit->update(['status' => 'in_consultation']);

        $medicines = Medicine::where('is_active', true)->with('activeBatches')->orderBy('name')->get();

        return view('doctor.consultation.room', compact('visit', 'medicines'));
    }

    public function storePrescription(Request $request, OpdVisit $visit)
    {
        $validated = $request->validate([
            'diagnosis_notes' => 'required|string',
            'advice' => 'nullable|string',
            'follow_up_date' => 'nullable|date|after_or_equal:today',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.dosage' => 'required|string',
            'items.*.duration_days' => 'required|integer|min:1',
            'items.*.instructions' => 'nullable|string',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $prescription = Prescription::create([
            'patient_id' => $visit->patient_id,
            'doctor_id' => Auth::id(),
            'opd_visit_id' => $visit->id,
            'diagnosis_notes' => $validated['diagnosis_notes'],
            'advice' => $validated['advice'] ?? null,
            'follow_up_date' => $validated['follow_up_date'] ?? null,
            'pharmacy_status' => 'pending',
        ]);

        foreach ($validated['items'] as $item) {
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'medicine_id' => $item['medicine_id'],
                'dosage' => $item['dosage'],
                'duration_days' => $item['duration_days'],
                'instructions' => $item['instructions'] ?? null,
                'quantity' => $item['quantity'],
                'is_dispensed' => false,
            ]);
        }

        $visit->update(['status' => 'completed']);

        return redirect()->route('doctor.consultations.index')
            ->with('success', 'Consultation completed and Prescription #' . $prescription->id . ' created & sent to pharmacy queue!');
    }

    public function downloadPdf(Prescription $prescription, PdfService $pdfService)
    {
        return $pdfService->generatePrescriptionPdf($prescription);
    }
}
