<?php

namespace App\Services;

use App\Models\Department;
use App\Models\LeaveType;
use App\Models\RoomType;
use App\Models\Setting;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TenantProvisioningService
{
    public function provision(array $data): Tenant
    {
        $tenant = Tenant::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['slug'] ?? $data['name']),
            'domain' => $data['domain'] ?? null,
            'subdomain' => $data['subdomain'] ?? Str::slug($data['slug'] ?? $data['name']),
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'plan' => $data['plan'] ?? 'pro',
            'status' => 'active',
            'trial_ends_at' => now()->addDays(14),
            'subscription_ends_at' => now()->addDays(30),
            'settings' => [
                'currency' => $data['currency'] ?? 'USD',
                'timezone' => $data['timezone'] ?? 'UTC',
            ],
        ]);

        // Temporarily activate tenant context for seeding default tenant data
        TenantContext::setTenant($tenant);

        try {
            // 1. Create Default Settings
            Setting::create([
                'tenant_id' => $tenant->id,
                'hospital_name' => $tenant->name,
                'hospital_email' => $tenant->email ?? 'admin@' . $tenant->subdomain . '.com',
                'hospital_phone' => $tenant->phone ?? '+1 555-0100',
                'hospital_address' => $tenant->address ?? 'Main Street, City',
                'primary_color' => '#0f172a',
                'secondary_color' => '#2563eb',
                'accent_color' => '#06b6d4',
                'theme_preset' => 'ocean_dark',
                'tax_percentage' => 5.00,
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'timezone' => 'UTC',
            ]);

            // 2. Seed Default Departments
            $defaultDepts = ['Outpatient (OPD)', 'Emergency & Casualty', 'Cardiology', 'Pediatrics', 'Pharmacy', 'General Medicine'];
            foreach ($defaultDepts as $deptName) {
                Department::create([
                    'tenant_id' => $tenant->id,
                    'name' => $deptName,
                    'code' => strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $deptName), 0, 4)),
                    'is_active' => true,
                ]);
            }

            // 3. Seed Default Room Types
            $defaultRoomTypes = [
                ['name' => 'General Ward', 'per_day_rate' => 50],
                ['name' => 'Semi-Private Room', 'per_day_rate' => 120],
                ['name' => 'Private Room', 'per_day_rate' => 250],
                ['name' => 'Intensive Care Unit (ICU)', 'per_day_rate' => 600],
            ];
            foreach ($defaultRoomTypes as $rt) {
                RoomType::create(array_merge($rt, ['tenant_id' => $tenant->id]));
            }

            // 4. Seed Default Leave Types
            $defaultLeaveTypes = [
                ['name' => 'Casual Leave', 'max_days_per_year' => 12],
                ['name' => 'Sick Leave', 'max_days_per_year' => 10],
                ['name' => 'Earned Leave', 'max_days_per_year' => 15],
            ];
            foreach ($defaultLeaveTypes as $lt) {
                LeaveType::create(array_merge($lt, ['tenant_id' => $tenant->id]));
            }

            // 5. Create Primary Admin User for the Tenant
            $adminUser = User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['admin_name'] ?? ($tenant->name . ' Admin'),
                'email' => $data['admin_email'] ?? ('admin@' . $tenant->subdomain . '.com'),
                'password' => Hash::make($data['admin_password'] ?? 'Password123!'),
                'is_super_admin' => false,
            ]);

            // Assign Spatie Role if available
            $superAdminRole = Role::where('name', 'Super Admin')->first();
            if ($superAdminRole) {
                $adminUser->assignRole($superAdminRole);
            }
        } finally {
            TenantContext::clear();
        }

        return $tenant;
    }
}
