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

        // 4. Super Admin System Account
        $admin = User::firstOrCreate(
            ['email' => 'admin@bhardahospital.com'],
            ['name' => 'System Admin', 'password' => Hash::make('password')]
        );
        $admin->assignRole('Super Admin');

        // 5. Doctor Jignesh Bharda (Pediatrics - Super Admin & Doctor)
        $docJignesh = User::firstOrCreate(
            ['email' => 'dr.jignesh@bhardahospital.com'],
            ['name' => 'Dr. Jignesh Bharda, MD', 'password' => Hash::make('password')]
        );
        $docJignesh->syncRoles(['Super Admin', 'Doctor']);
        StaffProfile::firstOrCreate(
            ['user_id' => $docJignesh->id],
            [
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

        for ($w = 0; $w <= 6; $w++) {
            DoctorSchedule::firstOrCreate(
                ['doctor_id' => $docJignesh->id, 'weekday' => $w],
                ['start_time' => '09:00:00', 'end_time' => '13:00:00', 'slot_duration_minutes' => 30, 'max_patients_per_slot' => 1]
            );
        }

        // 6. Doctor Sharma (Cardiology)
        $docSharma = User::firstOrCreate(
            ['email' => 'dr.sharma@bhardahospital.com'],
            ['name' => 'Dr. Rajesh Sharma, MD', 'password' => Hash::make('password')]
        );
        $docSharma->assignRole('Doctor');
        StaffProfile::firstOrCreate(
            ['user_id' => $docSharma->id],
            [
                'department_id' => $cardio->id,
                'designation' => 'Senior Consultant Cardiologist',
                'speciality' => 'Cardiology',
                'consultation_fee' => 500.00,
                'qualification' => 'MBBS, MD (Cardiology), DM',
                'experience_years' => 15,
                'registration_no' => 'GMC-98765',
                'phone' => '+91 98250 22222',
                'joining_date' => '2015-06-01',
            ]
        );

        for ($w = 0; $w <= 6; $w++) {
            DoctorSchedule::firstOrCreate(
                ['doctor_id' => $docSharma->id, 'weekday' => $w],
                ['start_time' => '09:00:00', 'end_time' => '13:00:00', 'slot_duration_minutes' => 30, 'max_patients_per_slot' => 1]
            );
        }

        // 7. Doctor Patel (Orthopedics)
        $docPatel = User::firstOrCreate(
            ['email' => 'dr.patel@bhardahospital.com'],
            ['name' => 'Dr. Priya Patel, MS', 'password' => Hash::make('password')]
        );
        $docPatel->assignRole('Doctor');
        StaffProfile::firstOrCreate(
            ['user_id' => $docPatel->id],
            [
                'department_id' => $ortho->id,
                'designation' => 'Consultant Orthopedic Surgeon',
                'speciality' => 'Orthopedics',
                'consultation_fee' => 450.00,
                'qualification' => 'MBBS, MS (Ortho)',
                'experience_years' => 10,
                'registration_no' => 'GMC-54321',
                'phone' => '+91 98250 33333',
                'joining_date' => '2018-03-15',
            ]
        );

        for ($w = 0; $w <= 6; $w++) {
            DoctorSchedule::firstOrCreate(
                ['doctor_id' => $docPatel->id, 'weekday' => $w],
                ['start_time' => '14:00:00', 'end_time' => '18:00:00', 'slot_duration_minutes' => 30, 'max_patients_per_slot' => 1]
            );
        }

        // 8. Receptionist
        $receptionist = User::firstOrCreate(['email' => 'reception@bhardahospital.com'], ['name' => 'Sunita Verma (Reception)', 'password' => Hash::make('password')]);
        $receptionist->assignRole('Receptionist');

        // 9. Nurse
        $nurse = User::firstOrCreate(['email' => 'nurse@bhardahospital.com'], ['name' => 'Nurse Ananya Roy', 'password' => Hash::make('password')]);
        $nurse->assignRole('Nurse');

        // 10. Pharmacist
        $pharmacist = User::firstOrCreate(['email' => 'pharmacist@bhardahospital.com'], ['name' => 'Amit Shah (Pharmacist)', 'password' => Hash::make('password')]);
        $pharmacist->assignRole('Pharmacist');

        // 11. Accountant
        $accountant = User::firstOrCreate(['email' => 'accountant@bhardahospital.com'], ['name' => 'Suresh Joshi (Billing)', 'password' => Hash::make('password')]);
        $accountant->assignRole('Accountant');

        // 12. Patient User & Patient Record
        $patientUser = User::firstOrCreate(['email' => 'patient@bhardahospital.com'], ['name' => 'Rahul Mehta', 'password' => Hash::make('password')]);
        $patientUser->assignRole('Patient');

        $patient = Patient::firstOrCreate(
            ['patient_code' => 'PT-000101'],
            [
                'user_id' => $patientUser->id,
                'first_name' => 'Rahul',
                'last_name' => 'Mehta',
                'dob' => '1990-05-15',
                'gender' => 'male',
                'blood_group' => 'B+',
                'phone' => '+91 98250 12345',
                'email' => 'patient@bhardahospital.com',
                'address' => 'Station Road, Keshod, Junagadh, Gujarat 362220',
                'emergency_contact_name' => 'Pooja Mehta',
                'emergency_contact_phone' => '+91 98250 12346',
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
