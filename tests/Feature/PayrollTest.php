<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_super_admin_can_access_payroll_and_generate_bulk_slips(): void
    {
        $admin = User::role('Super Admin')->first();

        $response = $this->actingAs($admin)->get(route('admin.payroll.index'));
        $response->assertStatus(200);

        // Bulk generate payroll
        $genResponse = $this->actingAs($admin)->post(route('admin.payroll.generate-bulk'), [
            'month' => now()->month,
            'year' => now()->year,
        ]);

        $genResponse->assertRedirect();
        $this->assertDatabaseHas('payslips', [
            'month' => now()->month,
            'year' => now()->year,
        ]);
    }
}
