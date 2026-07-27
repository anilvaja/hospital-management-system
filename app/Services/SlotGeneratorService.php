<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use App\Models\DoctorSlotOverride;
use App\Models\User;
use Carbon\Carbon;

class SlotGeneratorService
{
    /**
     * Get available appointment time slots for a given doctor and date.
     *
     * @param User|int $doctor Doctor model or ID
     * @param string|Carbon $date Target date (Y-m-d)
     * @return array Array of slots e.g. [['start' => '09:00', 'end' => '09:15', 'available' => true]]
     */
    public function availableSlots($doctor, $date): array
    {
        $doctorId = $doctor instanceof User ? $doctor->id : $doctor;
        $carbonDate = Carbon::parse($date)->startOfDay();
        $dateStr = $carbonDate->format('Y-m-d');

        // 1. Check if doctor is on approved leave for this date
        $isOnLeave = DoctorLeave::where('doctor_id', $doctorId)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $dateStr)
            ->whereDate('end_date', '>=', $dateStr)
            ->exists();

        if ($isOnLeave) {
            return []; // Doctor unavailable on this date
        }

        // 2. Find schedule for weekday (0 = Sunday, 6 = Saturday)
        $weekday = $carbonDate->dayOfWeek;
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('weekday', $weekday)
            ->where('is_active', true)
            ->get();

        if ($schedules->isEmpty()) {
            // Fallback default schedule (09:00 AM - 05:00 PM) if no specific weekday schedule set
            $schedules = collect([
                (object) [
                    'start_time' => '09:00:00',
                    'end_time' => '17:00:00',
                    'slot_duration_minutes' => 30,
                    'max_patients_per_slot' => 1,
                ]
            ]);
        }

        // Fetch existing booked/confirmed appointments for this doctor & date
        $existingAppointments = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $dateStr)
            ->whereIn('status', ['booked', 'confirmed', 'completed'])
            ->get()
            ->groupBy('slot_start_time');

        // Fetch doctor slot overrides (blocks/extras)
        $overrides = DoctorSlotOverride::where('doctor_id', $doctorId)
            ->whereDate('override_date', $dateStr)
            ->get();

        $slots = [];

        foreach ($schedules as $schedule) {
            $startTime = Carbon::parse($dateStr . ' ' . $schedule->start_time);
            $endTime = Carbon::parse($dateStr . ' ' . $schedule->end_time);
            $duration = $schedule->slot_duration_minutes ?? 15;
            $maxPatients = $schedule->max_patients_per_slot ?? 1;

            while ($startTime->copy()->addMinutes($duration)->lte($endTime)) {
                $slotStartStr = $startTime->format('H:i:s');
                $slotEndStr = $startTime->copy()->addMinutes($duration)->format('H:i:s');
                $displayTime = $startTime->format('g:i A') . ' - ' . $startTime->copy()->addMinutes($duration)->format('g:i A');

                // 3. Check overrides (ad-hoc blocks)
                $isBlockedByOverride = $overrides->where('type', 'block')
                    ->filter(function ($override) use ($slotStartStr, $slotEndStr) {
                        return $override->slot_start_time <= $slotStartStr && $override->slot_end_time >= $slotEndStr;
                    })->isNotEmpty();

                if (!$isBlockedByOverride) {
                    $bookedCount = isset($existingAppointments[$slotStartStr]) ? $existingAppointments[$slotStartStr]->count() : 0;

                    if ($bookedCount < $maxPatients) {
                        $slots[] = [
                            'start_time' => $slotStartStr,
                            'end_time' => $slotEndStr,
                            'display_time' => $displayTime,
                            'booked_count' => $bookedCount,
                            'max_capacity' => $maxPatients,
                        ];
                    }
                }

                $startTime->addMinutes($duration);
            }
        }

        return $slots;
    }
}
