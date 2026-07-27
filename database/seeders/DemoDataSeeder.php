<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Department;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\LeaveType;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\MedicineCategory;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Room;
use App\Models\RoomAllocation;
use App\Models\RoomType;
use App\Models\Setting;
use App\Models\StaffProfile;
use App\Models\Tenant;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 0. SaaS Global Super Admin User
        User::firstOrCreate(
            ['email' => 'saas.admin@hms-saas.com'],
            [
                'name' => 'SaaS Master Admin',
                'password' => Hash::make('password'),
                'is_super_admin' => true,
            ]
        );

        // 1. Create Tenant 1: Bharda Hospital
        $bhardaTenant = Tenant::firstOrCreate(
            ['slug' => 'bharda-hospital'],
            [
                'name' => 'Bharda Hospital',
                'subdomain' => 'bharda',
                'email' => 'contact@bhardahospital.com',
                'phone' => '+91 98250 11111',
                'address' => 'Pipaliya Nagar, State Highway 31, Keshod, Junagadh - 362220, Gujarat',
                'plan' => 'enterprise',
                'status' => 'active',
                'trial_ends_at' => now()->addDays(30),
                'subscription_ends_at' => now()->addYear(),
            ]
        );

        TenantContext::setTenant($bhardaTenant);

        // Bharda Hospital Settings
        Setting::firstOrCreate(
            ['tenant_id' => $bhardaTenant->id],
            [
                'hospital_name' => 'Bharda Hospital',
                'hospital_email' => 'contact@bhardahospital.com',
                'hospital_phone' => '+91 98250 11111',
                'hospital_address' => 'Pipaliya Nagar, State Highway 31, Keshod, Junagadh - 362220, Gujarat',
                'tax_percentage' => 18.00,
                'currency_symbol' => '₹',
                'currency_code' => 'INR',
                'timezone' => 'Asia/Kolkata',
            ]
        );

        // Bharda Departments
        $cardio = Department::firstOrCreate(['tenant_id' => $bhardaTenant->id, 'code' => 'CARD'], ['name' => 'Cardiology', 'description' => 'Heart & Vascular Care']);
        $pedia = Department::firstOrCreate(['tenant_id' => $bhardaTenant->id, 'code' => 'PED'], ['name' => 'Pediatrics', 'description' => 'Child Health Care']);
        $genMed = Department::firstOrCreate(['tenant_id' => $bhardaTenant->id, 'code' => 'GEN'], ['name' => 'General Medicine', 'description' => 'Internal Medicine & OPD']);

        // Bharda Hospital Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@bhardahospital.com'],
            ['tenant_id' => $bhardaTenant->id, 'name' => 'System Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole('Super Admin');

        // Bharda Doctor
        $docJignesh = User::firstOrCreate(
            ['email' => 'dr.jignesh@bhardahospital.com'],
            ['tenant_id' => $bhardaTenant->id, 'name' => 'Dr. Jignesh Bharda, MD', 'password' => Hash::make('password')]
        );
        $docJignesh->syncRoles(['Super Admin', 'Doctor']);

        StaffProfile::firstOrCreate(
            ['user_id' => $docJignesh->id],
            [
                'tenant_id' => $bhardaTenant->id,
                'department_id' => $pedia->id,
                'designation' => 'Chief Pediatrician & Medical Director',
                'speciality' => 'Pediatrics',
                'consultation_fee' => 600.00,
                'qualification' => 'MBBS, MD (Pediatrics), DCH',
                'experience_years' => 18,
                'registration_no' => 'GMC-45678',
                'phone' => '+91 98250 11111',
                'joining_date' => '2012-04-01',
            ]
        );

        // Bharda Patient
        $patient1 = Patient::firstOrCreate(
            ['patient_code' => 'PAT-1001'],
            [
                'tenant_id' => $bhardaTenant->id,
                'first_name' => 'Ramesh',
                'last_name' => 'Patel',
                'dob' => '1985-06-15',
                'gender' => 'Male',
                'blood_group' => 'O+',
                'phone' => '+91 98980 12345',
                'email' => 'ramesh.patel@example.com',
                'created_by' => $admin->id,
            ]
        );

        TenantContext::clear();

        // 2. Create Tenant 2: Apollo Care Clinic
        $apolloTenant = Tenant::firstOrCreate(
            ['slug' => 'apollo-care'],
            [
                'name' => 'Apollo Care Clinic',
                'subdomain' => 'apollo',
                'email' => 'info@apollocare.com',
                'phone' => '+1 555-0199',
                'address' => '450 Health Avenue, Suite 100, New York, NY',
                'plan' => 'pro',
                'status' => 'active',
                'trial_ends_at' => now()->addDays(14),
                'subscription_ends_at' => now()->addDays(30),
            ]
        );

        TenantContext::setTenant($apolloTenant);

        Setting::firstOrCreate(
            ['tenant_id' => $apolloTenant->id],
            [
                'hospital_name' => 'Apollo Care Clinic',
                'hospital_email' => 'info@apollocare.com',
                'hospital_phone' => '+1 555-0199',
                'hospital_address' => '450 Health Avenue, Suite 100, New York, NY',
                'tax_percentage' => 8.875,
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'timezone' => 'America/New_York',
            ]
        );

        $apolloAdmin = User::firstOrCreate(
            ['email' => 'admin@apollocare.com'],
            ['tenant_id' => $apolloTenant->id, 'name' => 'Apollo Admin', 'password' => Hash::make('password')]
        );
        $apolloAdmin->assignRole('Super Admin');

        $apolloPatient = Patient::firstOrCreate(
            ['patient_code' => 'PAT-2001'],
            [
                'tenant_id' => $apolloTenant->id,
                'first_name' => 'Sarah',
                'last_name' => 'Connor',
                'dob' => '1990-03-22',
                'gender' => 'Female',
                'blood_group' => 'A+',
                'phone' => '+1 555-0188',
                'email' => 'sarah.c@example.com',
                'created_by' => $apolloAdmin->id,
            ]
        );

        TenantContext::clear();
    }
}
