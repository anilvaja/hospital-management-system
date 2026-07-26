<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Patient management
            'patients.view',
            'patients.create',
            'patients.edit',
            'patients.delete',

            // OPD management
            'opd.manage',
            'opd.view',

            // Appointments
            'appointments.book',
            'appointments.cancel',
            'appointments.view-all',
            'appointments.view-own',

            // Hospitalization / IPD
            'hospitalization.admit',
            'hospitalization.discharge',
            'hospitalization.manage',

            // Prescriptions
            'prescriptions.create',
            'prescriptions.view',

            // Pharmacy
            'pharmacy.stock.manage',
            'pharmacy.sell',
            'pharmacy.purchase',
            'pharmacy.import',

            // Rooms
            'rooms.manage',
            'rooms.allocate',

            // Billing & Invoices
            'billing.create',
            'billing.view',
            'billing.refund',

            // Reports
            'reports.view',
            'reports.export',

            // Staff & Leave
            'staff.manage',
            'leaves.approve',
            'leaves.apply',

            // Payroll & Salary
            'salary.manage',
            'salary.view-own',

            // Admin & System Settings
            'users.manage',
            'roles.manage',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles definition
        $roles = [
            'Super Admin' => $permissions, // all permissions
            'Admin' => array_diff($permissions, ['roles.manage', 'settings.manage']),
            'Receptionist' => [
                'patients.view', 'patients.create', 'patients.edit',
                'opd.manage', 'opd.view',
                'appointments.book', 'appointments.cancel', 'appointments.view-all',
                'rooms.manage', 'rooms.allocate',
                'billing.create', 'billing.view',
            ],
            'Doctor' => [
                'patients.view',
                'opd.view', 'opd.manage',
                'appointments.view-own',
                'hospitalization.manage', 'hospitalization.discharge',
                'prescriptions.create', 'prescriptions.view',
                'leaves.apply',
                'salary.view-own',
            ],
            'Nurse' => [
                'patients.view',
                'opd.view',
                'hospitalization.manage',
                'prescriptions.view',
                'leaves.apply',
            ],
            'Pharmacist' => [
                'prescriptions.view',
                'pharmacy.stock.manage', 'pharmacy.sell', 'pharmacy.purchase', 'pharmacy.import',
                'billing.create', 'billing.view',
                'reports.view', 'reports.export',
                'leaves.apply',
            ],
            'Accountant' => [
                'billing.create', 'billing.view', 'billing.refund',
                'reports.view', 'reports.export',
                'salary.manage', 'salary.view-own',
                'leaves.apply',
            ],
            'Lab Technician' => [
                'patients.view',
                'leaves.apply',
            ],
            'Patient' => [
                'appointments.view-own',
                'appointments.book',
                'prescriptions.view',
                'billing.view',
                'salary.view-own',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
