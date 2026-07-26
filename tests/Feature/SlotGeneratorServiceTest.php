<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorLeave;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\User;
use App\Services\SlotGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotGeneratorServiceTest extends TestCase
{
    use RefreshDatabase;

    protected SlotGeneratorService $slotService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->slotService = new SlotGeneratorService();
        $this->seed();
    }

    public function test_available_slots_generated_from_doctor_schedule(): void
    {
        $doctor = User::role('Doctor')->first();
        
        // Find next Monday
        $monday = now()->next(1)->toDateString();

        $slots = $this->slotService->availableSlots($doctor, $monday);

        $this->assertNotEmpty($slots);
        $this->assertArrayHasKey('start_time', $slots[0]);
        $this->assertArrayHasKey('display_time', $slots[0]);
    }

    public function test_approved_doctor_leave_returns_empty_slots(): void
    {
        $doctor = User::role('Doctor')->first();
        $targetDate = '2026-08-10'; // Monday

        // Create approved leave
        DoctorLeave::create([
            'doctor_id' => $doctor->id,
            'start_date' => '2026-08-10',
            'end_date' => '2026-08-12',
            'reason' => 'Attending Cardiology Conference',
            'status' => 'approved',
        ]);

        $slots = $this->slotService->availableSlots($doctor, $targetDate);

        $this->assertEmpty($slots, 'Approved doctor leave must return empty slots list immediately.');
    }

    public function test_booked_slot_reaches_capacity(): void
    {
        $doctor = User::role('Doctor')->first();
        $patient = Patient::first();
        $monday = now()->next(1)->toDateString();

        // Get candidate slots
        $candidateSlots = $this->slotService->availableSlots($doctor, $monday);
        $firstSlot = $candidateSlots[0];

        // Book the slot
        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $monday,
            'slot_start_time' => $firstSlot['start_time'],
            'slot_end_time' => $firstSlot['end_time'],
            'status' => 'booked',
            'booking_source' => 'front_desk',
        ]);

        // Check available slots again
        $updatedSlots = $this->slotService->availableSlots($doctor, $monday);
        $bookedSlotExists = collect($updatedSlots)->contains('start_time', $firstSlot['start_time']);

        $this->assertFalse($bookedSlotExists, 'Fully booked time slot must be removed from available candidates.');
    }
}
