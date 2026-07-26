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
use App\Models\StockLedger;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Hospital Settings
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'hospital_name' => 'St. Jude International Hospital',
                'hospital_email' => 'contact@stjudehospital.com',
                'hospital_phone' => '+1 (555) 019-2834',
                'hospital_address' => '100 Healthcare Boulevard, Suite 400, Metro City',
                'tax_percentage' => 18.00,
                'currency_symbol' => '₹',
                'currency_code' => 'INR',
                'timezone' => 'UTC',
            ]
        );

        // 2. Leave Types
        LeaveType::firstOrCreate(['name' => 'Casual Leave'], ['max_days_per_year' => 12]);
        LeaveType::firstOrCreate(['name' => 'Sick Leave'], ['max_days_per_year' => 10]);
        LeaveType::firstOrCreate(['name' => 'Earned Leave'], ['max_days_per_year' => 15]);
        LeaveType::firstOrCreate(['name' => 'Maternity Leave'], ['max_days_per_year' => 90]);

        // 3. Departments
        $cardio = Department::firstOrCreate(['code' => 'CARD'], ['name' => 'Cardiology', 'description' => 'Heart & Vascular Care']);
        $ortho = Department::firstOrCreate(['code' => 'ORTH'], ['name' => 'Orthopedics', 'description' => 'Bone & Joint Surgery']);
        $pedia = Department::firstOrCreate(['code' => 'PED'], ['name' => 'Pediatrics', 'description' => 'Child Health Care']);
        $genMed = Department::firstOrCreate(['code' => 'GEN'], ['name' => 'General Medicine', 'description' => 'Internal Medicine & OPD']);

        // 4. Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@hospital.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole('Super Admin');

        // 5. Receptionist
        $receptionist = User::firstOrCreate(
            ['email' => 'reception@hospital.com'],
            ['name' => 'Sarah Jenkins (Reception)', 'password' => Hash::make('password')]
        );
        $receptionist->assignRole('Receptionist');

        // 6. Doctor Smith (Cardiology)
        $docSmith = User::firstOrCreate(
            ['email' => 'dr.smith@hospital.com'],
            ['name' => 'Dr. Robert Smith, MD', 'password' => Hash::make('password')]
        );
        $docSmith->assignRole('Doctor');
        StaffProfile::firstOrCreate(
            ['user_id' => $docSmith->id],
            [
                'department_id' => $cardio->id,
                'designation' => 'Senior Consultant Cardiologist',
                'speciality' => 'Cardiology',
                'consultation_fee' => 500.00,
                'qualification' => 'MBBS, MD (Cardiology), FACC',
                'experience_years' => 15,
                'registration_no' => 'MC-98765',
                'phone' => '+1 555-0101',
                'joining_date' => '2015-06-01',
            ]
        );

        for ($w = 1; $w <= 5; $w++) {
            DoctorSchedule::firstOrCreate(
                ['doctor_id' => $docSmith->id, 'weekday' => $w],
                ['start_time' => '09:00:00', 'end_time' => '13:00:00', 'slot_duration_minutes' => 30, 'max_patients_per_slot' => 1]
            );
        }

        // 7. Doctor Adams (Orthopedics)
        $docAdams = User::firstOrCreate(
            ['email' => 'dr.adams@hospital.com'],
            ['name' => 'Dr. Emily Adams, MS', 'password' => Hash::make('password')]
        );
        $docAdams->assignRole('Doctor');
        StaffProfile::firstOrCreate(
            ['user_id' => $docAdams->id],
            [
                'department_id' => $ortho->id,
                'designation' => 'Consultant Orthopedic Surgeon',
                'speciality' => 'Orthopedics',
                'consultation_fee' => 450.00,
                'qualification' => 'MBBS, MS (Ortho)',
                'experience_years' => 10,
                'registration_no' => 'MC-54321',
                'phone' => '+1 555-0102',
                'joining_date' => '2018-03-15',
            ]
        );

        for ($w = 1; $w <= 5; $w++) {
            DoctorSchedule::firstOrCreate(
                ['doctor_id' => $docAdams->id, 'weekday' => $w],
                ['start_time' => '14:00:00', 'end_time' => '18:00:00', 'slot_duration_minutes' => 30, 'max_patients_per_slot' => 1]
            );
        }

        // 8. Nurse
        $nurse = User::firstOrCreate(['email' => 'nurse@hospital.com'], ['name' => 'Nurse Clara Barton', 'password' => Hash::make('password')]);
        $nurse->assignRole('Nurse');

        // 9. Pharmacist
        $pharmacist = User::firstOrCreate(['email' => 'pharmacist@hospital.com'], ['name' => 'Mark Vance (Pharmacist)', 'password' => Hash::make('password')]);
        $pharmacist->assignRole('Pharmacist');

        // 10. Accountant
        $accountant = User::firstOrCreate(['email' => 'accountant@hospital.com'], ['name' => 'David Miller (Billing)', 'password' => Hash::make('password')]);
        $accountant->assignRole('Accountant');

        // 11. Patient User & Patient Record
        $patientUser = User::firstOrCreate(['email' => 'patient@hospital.com'], ['name' => 'John Doe', 'password' => Hash::make('password')]);
        $patientUser->assignRole('Patient');

        $patient = Patient::firstOrCreate(
            ['patient_code' => 'PT-000101'],
            [
                'user_id' => $patientUser->id,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'dob' => '1988-04-12',
                'gender' => 'male',
                'blood_group' => 'O+',
                'phone' => '+1 555-9988',
                'email' => 'patient@hospital.com',
                'address' => '742 Evergreen Terrace, Springfield',
                'emergency_contact_name' => 'Jane Doe',
                'emergency_contact_phone' => '+1 555-9989',
                'allergies' => 'Penicillin',
                'created_by' => $receptionist->id,
            ]
        );

        // 12. Room Types & Rooms
        $generalType = RoomType::firstOrCreate(['name' => 'General Ward'], ['per_day_rate' => 100.00, 'description' => 'Multi-bed shared ward']);
        $privateType = RoomType::firstOrCreate(['name' => 'Private Deluxe Room'], ['per_day_rate' => 350.00, 'description' => 'Single private air-conditioned room with TV']);
        $icuType = RoomType::firstOrCreate(['name' => 'Intensive Care Unit (ICU)'], ['per_day_rate' => 800.00, 'description' => 'Critical care unit with continuous monitoring']);

        Room::firstOrCreate(['room_number' => 'GW-101'], ['room_type_id' => $generalType->id, 'floor' => '1st Floor', 'status' => 'available', 'capacity' => 4]);
        Room::firstOrCreate(['room_number' => 'PR-201'], ['room_type_id' => $privateType->id, 'floor' => '2nd Floor', 'status' => 'available', 'capacity' => 1]);
        Room::firstOrCreate(['room_number' => 'ICU-301'], ['room_type_id' => $icuType->id, 'floor' => '3rd Floor', 'status' => 'available', 'capacity' => 1]);

        // 13. Pharmacy Categories & Medicines
        $analgesic = MedicineCategory::firstOrCreate(['name' => 'Analgesics & Antipyretics']);
        $antibiotic = MedicineCategory::firstOrCreate(['name' => 'Antibiotics']);
        $cardioMed = MedicineCategory::firstOrCreate(['name' => 'Cardiovascular']);

        $medPara = Medicine::firstOrCreate(
            ['name' => 'Paracetamol 500mg'],
            [
                'generic_name' => 'Acetaminophen',
                'category_id' => $analgesic->id,
                'manufacturer' => 'GSK Pharma',
                'unit' => 'tablet',
                'reorder_level' => 50,
            ]
        );

        $batchPara = MedicineBatch::firstOrCreate(
            ['batch_no' => 'PARA-2026-X1'],
            [
                'medicine_id' => $medPara->id,
                'expiry_date' => now()->addYear()->toDateString(),
                'purchase_price' => 1.20,
                'mrp' => 3.00,
                'quantity_in_stock' => 500,
                'supplier_name' => 'Apex Healthcare Wholesalers',
                'purchased_at' => now(),
            ]
        );

        $medAmox = Medicine::firstOrCreate(
            ['name' => 'Amoxicillin 500mg'],
            [
                'generic_name' => 'Amoxicillin Trihydrate',
                'category_id' => $antibiotic->id,
                'manufacturer' => 'Pfizer',
                'unit' => 'capsule',
                'reorder_level' => 30,
            ]
        );

        $batchAmox = MedicineBatch::firstOrCreate(
            ['batch_no' => 'AMX-2026-Y2'],
            [
                'medicine_id' => $medAmox->id,
                'expiry_date' => now()->addMonths(18)->toDateString(),
                'purchase_price' => 5.00,
                'mrp' => 12.50,
                'quantity_in_stock' => 200,
                'supplier_name' => 'Global Med Distributors',
                'purchased_at' => now(),
            ]
        );
    }
}
