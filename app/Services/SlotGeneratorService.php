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
            return [];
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

    /**
     * Validate if a target appointment slot is available for a doctor.
     *
     * @param User|int $doctor
     * @param string|Carbon $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $ignoreAppointmentId
     * @return array ['available' => bool, 'reason' => string|null, 'start_time' => string, 'end_time' => string]
     */
    public function validateSlotAvailability($doctor, $date, string $startTime, string $endTime, ?int $ignoreAppointmentId = null): array
    {
        $doctorId = $doctor instanceof User ? $doctor->id : $doctor;
        $dateStr = Carbon::parse($date)->format('Y-m-d');

        // Standardize time formatting to H:i:s
        $startStr = Carbon::parse($startTime)->format('H:i:s');
        $endStr = Carbon::parse($endTime)->format('H:i:s');

        // 1. Check Doctor Approved Leave
        $isOnLeave = DoctorLeave::where('doctor_id', $doctorId)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $dateStr)
            ->whereDate('end_date', '>=', $dateStr)
            ->exists();

        if ($isOnLeave) {
            return [
                'available' => false,
                'reason' => 'Doctor is on approved leave on the target date.',
                'start_time' => $startStr,
                'end_time' => $endStr,
            ];
        }

        // 2. Check Overlapping or Duplicate Booked Appointments
        $query = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $dateStr)
            ->whereIn('status', ['booked', 'confirmed'])
            ->where(function ($q) use ($startStr, $endStr) {
                // Exact start match OR time range overlap
                $q->where(function ($overlap) use ($startStr, $endStr) {
                    $overlap->whereTime('slot_start_time', '<', $endStr)
                            ->whereTime('slot_end_time', '>', $startStr);
                })
                ->orWhereTime('slot_start_time', '=', $startStr);
            });

        if ($ignoreAppointmentId) {
            $query->where('id', '!=', $ignoreAppointmentId);
        }

        $existingCount = $query->count();

        // 3. Determine max capacity for this schedule
        $weekday = Carbon::parse($dateStr)->dayOfWeek;
        $schedule = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('weekday', $weekday)
            ->where('is_active', true)
            ->first();

        $maxCapacity = $schedule->max_patients_per_slot ?? 1;

        if ($existingCount >= $maxCapacity) {
            return [
                'available' => false,
                'reason' => 'Selected time slot is already fully booked or conflicts with another appointment.',
                'start_time' => $startStr,
                'end_time' => $endStr,
            ];
        }

        return [
            'available' => true,
            'reason' => null,
            'start_time' => $startStr,
            'end_time' => $endStr,
        ];
    }
}
