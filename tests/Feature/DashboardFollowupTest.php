<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\DoctorLeave;
use App\Models\LeaveType;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardFollowupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'Super Admin']);
        Role::create(['name' => 'Doctor']);
        Role::create(['name' => 'Receptionist']);
    }

    public function test_cannot_book_appointment_when_doctor_is_on_approved_leave(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $patient = Patient::create([
            'patient_code' => 'PT-999001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'dob' => '1990-01-01',
            'gender' => 'male',
            'phone' => '+91 99999 88888',
        ]);

        $leaveType = LeaveType::create(['name' => 'Casual Leave', 'max_days_per_year' => 12]);

        DoctorLeave::create([
            'doctor_id' => $doctor->id,
            'leave_type_id' => $leaveType->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'reason' => 'Medical Conference',
            'status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->post(route('appointments.store'), [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->addDay()->toDateString(),
            'slot_start_time' => '09:00:00',
            'slot_end_time' => '09:30:00',
            'booking_source' => 'front_desk',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('appointments', [
            'patient_id' => $patient->id,
            'appointment_date' => now()->addDay()->toDateString(),
        ]);
    }

    public function test_dashboard_displays_upcoming_2_day_appointments_and_followup_patients(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $patient = Patient::create([
            'patient_code' => 'PT-999002',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'dob' => '1992-02-02',
            'gender' => 'female',
            'phone' => '+91 99999 77777',
        ]);

        // Create 2-day appointment
        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => now()->addDay()->toDateString(),
            'slot_start_time' => '10:00:00',
            'slot_end_time' => '10:30:00',
            'status' => 'booked',
            'booking_source' => 'front_desk',
        ]);

        // Create prescription with follow-up date
        Prescription::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'diagnosis_notes' => 'Post-op recovery assessment',
            'advice' => 'Rest and hydration',
            'follow_up_date' => now()->addDays(2)->toDateString(),
            'pharmacy_status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Upcoming 2-Day Appointments Queue');
        $response->assertSee('Next Follow-Up Patients Details');
        $response->assertSee('Post-op recovery assessment');
    }
}
