<?php

namespace App\Http\Controllers\Hospitalization;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\DischargeSummary;
use App\Models\Patient;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\RoomType;
use App\Models\User;
use App\Models\VitalsLog;
use App\Services\BillingService;
use App\Services\PdfService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdmissionController extends Controller
{
    protected BillingService $billingService;
    protected PdfService $pdfService;

    public function __construct(BillingService $billingService, PdfService $pdfService)
    {
        $this->billingService = $billingService;
        $this->pdfService = $pdfService;
    }

    public function index()
    {
        $admissions = Admission::with(['patient', 'doctor', 'currentRoom.roomType'])
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('hospitalization.admissions.index', compact('admissions'));
    }

    public function roomsGrid()
    {
        $roomTypes = RoomType::with(['rooms.allocations' => function ($q) {
            $q->where('status', 'active')->with('admission.patient');
        }])->get();

        return view('hospitalization.rooms.grid', compact('roomTypes'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = User::role('Doctor')->with('staffProfile')->get();
        $availableRooms = Room::where('status', 'available')->with('roomType')->get();

        return view('hospitalization.admissions.create', compact('patients', 'doctors', 'availableRooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'room_id' => 'required|exists:rooms,id',
            'admission_reason' => 'required|string',
            'diagnosis' => 'nullable|string',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        if ($room->status !== 'available') {
            return back()->withInput()->with('error', 'Selected room is currently not available.');
        }

        $count = Admission::withTrashed()->count() + 1;
        $admNumber = sprintf('ADM-%06d', $count);

        $admission = Admission::create([
            'admission_number' => $admNumber,
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'admission_date' => now(),
            'admission_reason' => $validated['admission_reason'],
            'diagnosis' => $validated['diagnosis'] ?? null,
            'current_room_id' => $room->id,
            'status' => 'admitted',
            'created_by' => Auth::id(),
        ]);

        RoomAllocation::create([
            'room_id' => $room->id,
            'admission_id' => $admission->id,
            'bed_number' => 'Bed-1',
            'allocated_from' => now(),
            'status' => 'active',
            'allocated_by' => Auth::id(),
        ]);

        $room->update(['status' => 'occupied']);

        return redirect()->route('admissions.show', $admission->id)
            ->with('success', "Patient admitted successfully! Admission Number: {$admission->admission_number}");
    }

    public function show(Admission $admission)
    {
        $admission->load(['patient', 'doctor', 'currentRoom.roomType', 'roomAllocations.room.roomType', 'vitalsLogs', 'dischargeSummary']);
        $availableRooms = Room::where('status', 'available')->with('roomType')->get();

        // Calculate running itemized room charges estimation
        $runningAllocations = $admission->roomAllocations;
        $estimatedTotalRoomCharges = 0;
        $allocationsSummary = [];

        foreach ($runningAllocations as $alloc) {
            $start = Carbon::parse($alloc->allocated_from);
            $end = $alloc->allocated_to ? Carbon::parse($alloc->allocated_to) : now();
            $days = max(1, (int) ceil($start->diffInHours($end) / 24));
            $rate = (float) ($alloc->room->roomType->per_day_rate ?? 100.00);
            $subtotal = $days * $rate;
            $estimatedTotalRoomCharges += $subtotal;

            $allocationsSummary[] = [
                'allocation_id' => $alloc->id,
                'room_number' => $alloc->room->room_number ?? 'N/A',
                'room_type' => $alloc->room->roomType->name ?? 'Standard',
                'allocated_from' => $alloc->allocated_from,
                'allocated_to' => $alloc->allocated_to,
                'days' => $days,
                'rate' => $rate,
                'subtotal' => $subtotal,
                'status' => $alloc->status,
            ];
        }

        return view('hospitalization.admissions.show', compact(
            'admission',
            'availableRooms',
            'estimatedTotalRoomCharges',
            'allocationsSummary'
        ));
    }

    public function transferRoom(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'new_room_id' => 'required|exists:rooms,id',
        ]);

        if ($admission->status !== 'admitted') {
            return back()->with('error', 'Cannot transfer room for a non-admitted patient.');
        }

        $newRoom = Room::findOrFail($validated['new_room_id']);
        if ($newRoom->status !== 'available') {
            return back()->with('error', 'Selected new room is not available.');
        }

        if ($admission->current_room_id == $newRoom->id) {
            return back()->with('error', 'Patient is already in this room.');
        }

        // Close current active allocation
        $activeAllocation = RoomAllocation::where('admission_id', $admission->id)
            ->where('status', 'active')
            ->first();

        if ($activeAllocation) {
            $activeAllocation->update([
                'status' => 'vacated',
                'allocated_to' => now(),
            ]);
            $activeAllocation->room->update(['status' => 'available']);
        }

        // Create new allocation
        RoomAllocation::create([
            'room_id' => $newRoom->id,
            'admission_id' => $admission->id,
            'bed_number' => 'Bed-1',
            'allocated_from' => now(),
            'status' => 'active',
            'allocated_by' => Auth::id(),
        ]);

        $newRoom->update(['status' => 'occupied']);
        $admission->update(['current_room_id' => $newRoom->id]);

        return back()->with('success', "Patient transferred to Room {$newRoom->room_number} successfully!");
    }

    public function storeVitals(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'blood_pressure' => 'nullable|string',
            'pulse_rate' => 'nullable|numeric',
            'temperature' => 'nullable|numeric',
            'spo2' => 'nullable|numeric',
            'weight_kg' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        VitalsLog::create([
            'patient_id' => $admission->patient_id,
            'admission_id' => $admission->id,
            'blood_pressure' => $validated['blood_pressure'] ?? null,
            'pulse_rate' => $validated['pulse_rate'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'spo2' => $validated['spo2'] ?? null,
            'weight_kg' => $validated['weight_kg'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'recorded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Nursing vitals recorded successfully.');
    }

    public function discharge(Request $request, Admission $admission)
    {
        $validated = $request->validate([
            'final_diagnosis' => 'required|string',
            'treatment_summary' => 'required|string',
            'procedures_done' => 'nullable|string',
            'condition_on_discharge' => 'required|string',
            'follow_up_instructions' => 'nullable|string',
        ]);

        $dischargeSummary = DischargeSummary::create([
            'admission_id' => $admission->id,
            'final_diagnosis' => $validated['final_diagnosis'],
            'treatment_summary' => $validated['treatment_summary'],
            'procedures_done' => $validated['procedures_done'] ?? null,
            'condition_on_discharge' => $validated['condition_on_discharge'],
            'discharge_date' => now(),
            'follow_up_instructions' => $validated['follow_up_instructions'] ?? null,
            'prepared_by' => Auth::id(),
        ]);

        // Close current active room allocation & mark room available
        $activeAllocation = RoomAllocation::where('admission_id', $admission->id)->where('status', 'active')->first();
        if ($activeAllocation) {
            $activeAllocation->update(['status' => 'vacated', 'allocated_to' => now()]);
            $activeAllocation->room->update(['status' => 'available']);
        }

        // Calculate Itemized Multi-Room Charges across all allocations for this admission
        $allAllocations = RoomAllocation::where('admission_id', $admission->id)->with('room.roomType')->get();
        $invoiceItems = [];
        $totalSubtotal = 0;

        foreach ($allAllocations as $allocation) {
            $start = Carbon::parse($allocation->allocated_from);
            $end = $allocation->allocated_to ? Carbon::parse($allocation->allocated_to) : now();
            $days = max(1, (int) ceil($start->diffInHours($end) / 24));
            $roomRate = (float) ($allocation->room->roomType->per_day_rate ?? 100.00);

            $roomNum = $allocation->room->room_number ?? 'Room';
            $typeName = $allocation->room->roomType->name ?? 'Standard';

            $invoiceItems[] = [
                'description' => "Room Charge: {$roomNum} ({$typeName}) - {$days} Day(s) @ " . number_format($roomRate, 2) . "/day",
                'quantity' => $days,
                'unit_price' => $roomRate,
            ];

            $totalSubtotal += ($days * $roomRate);
        }

        $tax = round($totalSubtotal * 0.18, 2);

        $invoice = $this->billingService->createInvoice([
            'patient_id' => $admission->patient_id,
            'invoice_type' => 'admission',
            'admission_id' => $admission->id,
            'discount' => 0,
            'tax' => $tax,
        ], $invoiceItems, Auth::id());

        $admission->update([
            'status' => 'discharged',
            'discharge_summary_id' => $dischargeSummary->id,
        ]);

        return redirect()->route('admissions.show', $admission->id)
            ->with('success', "Patient discharged successfully. Final IPD Invoice #{$invoice->invoice_number} generated.");
    }

    public function downloadPdf(Admission $admission)
    {
        return $this->pdfService->generateDischargeSummaryPdf($admission);
    }
}
