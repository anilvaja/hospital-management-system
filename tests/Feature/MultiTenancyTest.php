<?php

namespace Tests\Feature;

use App\Http\Middleware\IdentifyTenantMiddleware;
use App\Models\Department;
use App\Models\Patient;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantContext;
use App\Services\TenantProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenancyTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_data_is_strictly_isolated_between_hospitals()
    {
        // 1. Create two distinct hospital tenants
        $tenantA = Tenant::create([
            'name' => 'Metro General Hospital',
            'slug' => 'metro-general',
            'subdomain' => 'metro',
            'plan' => 'pro',
            'status' => 'active',
        ]);

        $tenantB = Tenant::create([
            'name' => 'Sunrise Medical Center',
            'slug' => 'sunrise-medical',
            'subdomain' => 'sunrise',
            'plan' => 'pro',
            'status' => 'active',
        ]);

        // 2. Create patient under Tenant A
        TenantContext::setTenant($tenantA);
        $patientA = Patient::create([
            'patient_code' => 'PAT-A001',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'dob' => '1990-01-01',
            'gender' => 'Male',
            'phone' => '+1 555-0101',
        ]);

        // 3. Create patient under Tenant B
        TenantContext::setTenant($tenantB);
        $patientB = Patient::create([
            'patient_code' => 'PAT-B001',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'dob' => '1992-05-12',
            'gender' => 'Female',
            'phone' => '+1 555-0102',
        ]);

        // 4. Assert Tenant B cannot see Patient A
        TenantContext::setTenant($tenantB);
        $patientsUnderB = Patient::all();
        $this->assertCount(1, $patientsUnderB);
        $this->assertEquals('Jane', $patientsUnderB->first()->first_name);

        // 5. Assert Tenant A cannot see Patient B
        TenantContext::setTenant($tenantA);
        $patientsUnderA = Patient::all();
        $this->assertCount(1, $patientsUnderA);
        $this->assertEquals('John', $patientsUnderA->first()->first_name);

        TenantContext::clear();
    }

    public function test_automated_tenant_provisioning_service()
    {
        $provisioner = new TenantProvisioningService();

        $tenant = $provisioner->provision([
            'name' => 'St. Jude Childrens Hospital',
            'slug' => 'st-jude',
            'subdomain' => 'stjude',
            'email' => 'contact@stjude.org',
            'plan' => 'enterprise',
            'admin_name' => 'Dr. Paul Thomas',
            'admin_email' => 'paul@stjude.org',
            'admin_password' => 'SecurePass123!',
        ]);

        $this->assertDatabaseHas('tenants', [
            'slug' => 'st-jude',
            'subdomain' => 'stjude',
            'plan' => 'enterprise',
        ]);

        TenantContext::setTenant($tenant);

        // Verify default departments seeded for tenant
        $this->assertTrue(Department::where('name', 'Outpatient (OPD)')->exists());
        $this->assertTrue(User::where('email', 'paul@stjude.org')->exists());

        TenantContext::clear();
    }

    public function test_suspended_tenant_is_blocked_by_middleware()
    {
        $suspendedTenant = Tenant::create([
            'name' => 'Closed Down Hospital',
            'slug' => 'closed-hospital',
            'subdomain' => 'closed',
            'plan' => 'basic',
            'status' => 'suspended',
        ]);

        $user = User::create([
            'tenant_id' => $suspendedTenant->id,
            'name' => 'Staff User',
            'email' => 'staff@closed.com',
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)
            ->withHeaders(['X-Tenant-ID' => $suspendedTenant->id])
            ->get('/dashboard');

        $response->assertStatus(403);
    }
}
