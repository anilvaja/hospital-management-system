<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DoubleBookingPreventionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Super Admin']);
        Role::create(['name' => 'Doctor']);
        Role::create(['name' => 'Patient']);
    }

    public function test_prevents_duplicate_appointment_booking_for_same_doctor_and_slot(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $doctor = User::factory()->create(['name' => 'Dr. Jignesh Bharda']);
        $doctor->assignRole('Doctor');

        $patient1 = Patient::create([
            'patient_code' => 'PT-000101',
            'first_name' => 'Rahul',
            'last_name' => 'Mehta',
            'dob' => '1990-01-01',
            'gender' => 'male',
            'phone' => '+91 98989 11111',
        ]);

        $patient2 = Patient::create([
            'patient_code' => 'PT-000002',
            'first_name' => 'Anil',
            'last_name' => 'Vaja',
            'dob' => '1992-02-02',
            'gender' => 'male',
            'phone' => '+91 98989 22222',
        ]);

        $targetDate = now()->addDay()->toDateString();

        // 1. Book Patient 1 at 09:00:00 - 09:30:00
        $res1 = $this->actingAs($admin)->post(route('appointments.store'), [
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $targetDate,
            'slot_start_time' => '09:00:00',
            'slot_end_time' => '09:30:00',
            'booking_source' => 'front_desk',
        ]);

        $res1->assertRedirect(route('appointments.index'));
        $this->assertEquals(1, Appointment::where('patient_id', $patient1->id)->where('doctor_id', $doctor->id)->where('slot_start_time', '09:00:00')->count());

        // 2. Attempt to book Patient 2 at exact same slot (09:00:00 - 09:30:00) -> Should BE REJECTED
        $res2 = $this->actingAs($admin)->post(route('appointments.store'), [
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $targetDate,
            'slot_start_time' => '09:00:00',
            'slot_end_time' => '09:30:00',
            'booking_source' => 'front_desk',
        ]);

        $res2->assertSessionHas('error');
        $this->assertEquals(0, Appointment::where('patient_id', $patient2->id)->count());
    }

    public function test_prevents_overlapping_appointment_booking_range(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $patient1 = Patient::create([
            'patient_code' => 'PT-000103',
            'first_name' => 'Amit',
            'last_name' => 'Shah',
            'dob' => '1985-05-05',
            'gender' => 'male',
            'phone' => '+91 98989 33333',
        ]);

        $patient2 = Patient::create([
            'patient_code' => 'PT-000104',
            'first_name' => 'Priya',
            'last_name' => 'Patel',
            'dob' => '1995-08-08',
            'gender' => 'female',
            'phone' => '+91 98989 44444',
        ]);

        $targetDate = now()->addDay()->toDateString();

        // 1. Book Patient 1 from 09:00:00 to 09:30:00
        $this->actingAs($admin)->post(route('appointments.store'), [
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $targetDate,
            'slot_start_time' => '09:00:00',
            'slot_end_time' => '09:30:00',
            'booking_source' => 'front_desk',
        ]);

        // 2. Attempt to book Patient 2 from 09:15:00 to 09:45:00 (Overlapping range) -> Should BE REJECTED
        $response = $this->actingAs($admin)->post(route('appointments.store'), [
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => $targetDate,
            'slot_start_time' => '09:15:00',
            'slot_end_time' => '09:45:00',
            'booking_source' => 'front_desk',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('appointments', [
            'patient_id' => $patient2->id,
            'appointment_date' => $targetDate,
            'slot_start_time' => '09:15:00',
        ]);
    }
}
