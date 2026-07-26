<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Jobs\SyncDoctorLeaveWithAppointments;
use App\Models\DoctorLeave;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffLeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Super Admin & Admin see all requests; others see own
        if ($user->hasRole(['Super Admin', 'Admin']) || $user->hasPermissionTo('leaves.approve')) {
            $leaveRequests = LeaveRequest::with(['staff', 'leaveType', 'approver'])->orderBy('id', 'desc')->get();
            $doctorLeaves = DoctorLeave::with(['doctor', 'approver'])->orderBy('id', 'desc')->get();
        } else {
            $leaveRequests = LeaveRequest::where('staff_id', $user->id)->with('leaveType')->orderBy('id', 'desc')->get();
            $doctorLeaves = DoctorLeave::where('doctor_id', $user->id)->orderBy('id', 'desc')->get();
        }

        $leaveTypes = LeaveType::all();

        return view('staff.leaves.index', compact('leaveRequests', 'doctorLeaves', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'leave_type_id' => 'nullable|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        if ($user->hasRole('Doctor')) {
            $leave = DoctorLeave::create([
                'doctor_id' => $user->id,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);

            ActivityLogger::log("Applied for Doctor Leave from {$leave->start_date->format('Y-m-d')} to {$leave->end_date->format('Y-m-d')}", $leave, $validated, 'created');
        } else {
            $leaveTypeId = $validated['leave_type_id'] ?? (LeaveType::firstOrCreate(['name' => 'Casual Leave'], ['max_days_per_year' => 12])->id);

            $leave = LeaveRequest::create([
                'staff_id' => $user->id,
                'leave_type_id' => $leaveTypeId,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'reason' => $validated['reason'],
                'status' => 'pending',
            ]);

            ActivityLogger::log("Applied for Staff Leave from {$leave->start_date->format('Y-m-d')} to {$leave->end_date->format('Y-m-d')}", $leave, $validated, 'created');
        }

        return back()->with('success', 'Leave application submitted for approval.');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:approved,rejected,pending', // Allows reverting back to pending
            'type' => 'required|in:doctor,staff',
        ]);

        if ($validated['type'] === 'doctor') {
            $docLeave = DoctorLeave::findOrFail($id);
            $oldStatus = $docLeave->status;
            
            $docLeave->update([
                'status' => $validated['status'],
                'approved_by' => Auth::id(),
            ]);

            if ($validated['status'] === 'approved') {
                dispatch(new SyncDoctorLeaveWithAppointments($docLeave));
            }

            ActivityLogger::log("Doctor Leave #{$docLeave->id} status changed from '{$oldStatus}' to '{$validated['status']}'", $docLeave, [
                'old_status' => $oldStatus,
                'new_status' => $validated['status'],
            ], 'updated');
        } else {
            $leave = LeaveRequest::findOrFail($id);
            $oldStatus = $leave->status;

            $leave->update([
                'status' => $validated['status'],
                'approved_by' => Auth::id(),
            ]);

            ActivityLogger::log("Staff Leave #{$leave->id} status changed from '{$oldStatus}' to '{$validated['status']}'", $leave, [
                'old_status' => $oldStatus,
                'new_status' => $validated['status'],
            ], 'updated');
        }

        return back()->with('success', "Leave status changed to '{$validated['status']}'. Audit history recorded.");
    }
}
