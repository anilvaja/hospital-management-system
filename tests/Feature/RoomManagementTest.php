<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolePermissionSeeder']);
    }

    public function test_admin_can_create_room_type_and_room(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $response = $this->actingAs($admin)->post(route('room-types.store'), [
            'name' => 'Deluxe Suite',
            'per_day_rate' => 5000.00,
            'description' => 'Luxury suite with attached lounge',
        ]);

        $response->assertRedirect(route('rooms.index'));
        $this->assertDatabaseHas('room_types', ['name' => 'Deluxe Suite', 'per_day_rate' => 5000.00]);

        $roomType = RoomType::where('name', 'Deluxe Suite')->first();

        $roomResponse = $this->actingAs($admin)->post(route('rooms.store'), [
            'room_type_id' => $roomType->id,
            'room_number' => 'DS-501',
            'floor' => '5th Floor',
            'capacity' => 1,
            'status' => 'available',
        ]);

        $roomResponse->assertRedirect(route('rooms.index'));
        $this->assertDatabaseHas('rooms', ['room_number' => 'DS-501', 'room_type_id' => $roomType->id]);
    }

    public function test_room_transfer_and_itemized_charge_calculation_on_discharge(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Super Admin');

        $doctor = User::factory()->create();
        $doctor->assignRole('Doctor');

        $patient = Patient::create([
            'patient_code' => 'PT-9999',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'dob' => '1990-01-01',
            'gender' => 'male',
            'phone' => '9876543210',
        ]);

        $typeA = RoomType::create(['name' => 'General Ward', 'per_day_rate' => 1000.00]);
        $typeB = RoomType::create(['name' => 'ICU', 'per_day_rate' => 5000.00]);

        $roomA = Room::create(['room_type_id' => $typeA->id, 'room_number' => 'GW-101', 'status' => 'available']);
        $roomB = Room::create(['room_type_id' => $typeB->id, 'room_number' => 'ICU-301', 'status' => 'available']);

        // 1. Admit patient in Room A
        $admitResp = $this->actingAs($admin)->post(route('admissions.store'), [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'room_id' => $roomA->id,
            'admission_reason' => 'High Fever',
        ]);

        $admission = Admission::first();
        $this->assertEquals($roomA->id, $admission->current_room_id);
        $this->assertEquals('occupied', $roomA->fresh()->status);

        // 2. Transfer patient to Room B (ICU)
        $transferResp = $this->actingAs($admin)->post(route('admissions.transfer-room', $admission->id), [
            'new_room_id' => $roomB->id,
        ]);

        $transferResp->assertSessionHas('success');
        $this->assertEquals($roomB->id, $admission->fresh()->current_room_id);
        $this->assertEquals('available', $roomA->fresh()->status);
        $this->assertEquals('occupied', $roomB->fresh()->status);
        $this->assertEquals(2, RoomAllocation::where('admission_id', $admission->id)->count());

        // 3. Discharge patient & verify itemized bill generated
        $dischargeResp = $this->actingAs($admin)->post(route('admissions.discharge', $admission->id), [
            'final_diagnosis' => 'Dengue Recovered',
            'treatment_summary' => 'IV fluids and ICU monitoring',
            'condition_on_discharge' => 'Recovered / Stable',
        ]);

        $dischargeResp->assertRedirect(route('admissions.show', $admission->id));
        $this->assertEquals('discharged', $admission->fresh()->status);
        $this->assertEquals('available', $roomB->fresh()->status);

        $invoice = $admission->fresh()->invoice;
        $this->assertNotNull($invoice);
        $this->assertCount(2, $invoice->items);
    }
}
