<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Models\DoctorLeave;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SyncDoctorLeaveWithAppointments implements ShouldQueue
{
    use Queueable;

    public DoctorLeave $leave;

    public function __construct(DoctorLeave $leave)
    {
        $this->leave = $leave;
    }

    public function handle(): void
    {
        if ($this->leave->status !== 'approved') {
            return;
        }

        $affectedAppointments = Appointment::where('doctor_id', $this->leave->doctor_id)
            ->whereBetween('appointment_date', [$this->leave->start_date->format('Y-m-d'), $this->leave->end_date->format('Y-m-d')])
            ->whereIn('status', ['booked', 'confirmed'])
            ->get();

        foreach ($affectedAppointments as $appointment) {
            $appointment->update([
                'status' => 'needs_reschedule',
                'notes' => ($appointment->notes ? $appointment->notes . "\n" : '') . "Flagged for reschedule due to approved doctor leave from {$this->leave->start_date->format('Y-m-d')} to {$this->leave->end_date->format('Y-m-d')}.",
            ]);

            Log::info("Appointment #{$appointment->id} for Patient #{$appointment->patient_id} flagged for reschedule due to Doctor #{$this->leave->doctor_id} leave.");
        }
    }
}
