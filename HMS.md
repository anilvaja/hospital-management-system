# AGENT.md — Hospital Management System (Laravel)

This file is the master build specification for an AI coding agent (or developer team)
to build a full-featured **Hospital Management System (HMS)** in **Laravel**, from an
empty repository to a production-ready application. Follow the phases in order.
Do not skip the schema or permission design — later modules depend on them.

---

## 1. Tech Stack & Base Decisions

| Layer | Choice | Notes |
|---|---|---|
| Framework | Laravel 11.x | Latest LTS-compatible release |
| PHP | 8.3+ | |
| DB | MySQL 8 / MariaDB 10.6+ | InnoDB, utf8mb4 |
| Auth | Laravel Breeze (or Fortify) + Spatie `laravel-permission` | Role/permission based, not gates hardcoded |
| Frontend | Blade + Livewire 3 + Alpine.js + Tailwind CSS | Server-rendered, minimal JS build complexity. (React/Inertia is an acceptable alternative if the team prefers an SPA feel — document the choice in README, don't mix both.) |
| Excel import/export | `maatwebsite/excel` (Laravel Excel) | For pharmacy bulk import/export and report exports |
| PDF | `barryvdh/laravel-dompdf` or `spatie/laravel-pdf` | Invoices, discharge summaries, prescriptions |
| Notifications | Laravel Notifications (mail + database) | Appointment reminders, leave approval, low stock alerts |
| Queue | Database or Redis driver | For PDF generation, notifications, imports |
| Media | `spatie/laravel-medialibrary` | Patient documents, reports, profile photos |
| Activity log | `spatie/laravel-activitylog` | Audit trail for sensitive actions (bills, prescriptions, discharge) |
| Testing | Pest or PHPUnit + Laravel Dusk (optional) | Feature tests per module |
| API (optional, for future mobile app) | Laravel Sanctum | Token auth for patient/staff app |

Install order:
```bash
composer create-project laravel/laravel hms
cd hms
composer require spatie/laravel-permission spatie/laravel-medialibrary spatie/laravel-activitylog
composer require maatwebsite/excel barryvdh/laravel-dompdf laravel/sanctum
composer require laravel/breeze --dev && php artisan breeze:install blade
npm install && npm run build
```

---

## 2. Roles & Permissions

Use Spatie `roles` + `permissions`, seeded via `RolePermissionSeeder`.

### Roles
1. **Super Admin** — full system access, manages hospital settings, roles, branches.
2. **Admin** — day-to-day hospital operations, staff management, billing oversight.
3. **Receptionist / Front Desk** — patient registration, OPD token, appointment booking, room allocation, billing at counter.
4. **Doctor** — OPD consultation, prescriptions, hospitalization notes, discharge summary, own appointment/leave management.
5. **Nurse** — vitals entry, ward/room patient care notes, medicine administration log.
6. **Pharmacist** — pharmacy stock, dispensing against prescriptions, sales, purchase entries.
7. **Accountant / Billing Staff** — invoices, payments, financial reports.
8. **Lab Technician** *(optional module, stubbed for future)* — lab test orders/results.
9. **Patient** — portal login to view own history, bills, appointments, prescriptions.

### Sample Permission Groups (granular, assign to roles via seeder)
```
patients.view, patients.create, patients.edit, patients.delete
opd.manage, opd.view
appointments.book, appointments.cancel, appointments.view-all, appointments.view-own
hospitalization.admit, hospitalization.discharge, hospitalization.manage
prescriptions.create, prescriptions.view
pharmacy.stock.manage, pharmacy.sell, pharmacy.purchase, pharmacy.import
rooms.manage, rooms.allocate
billing.create, billing.view, billing.refund
reports.view, reports.export
staff.manage, leaves.approve, leaves.apply
salary.manage, salary.view-own
users.manage, roles.manage, settings.manage
```

Never hardcode role checks like `if ($user->role == 'admin')`. Always use
`$user->can('permission.name')` or `@can` in Blade, and `Route::middleware('permission:x')`.

---

## 3. Core Database Schema (high level)

Build migrations in this dependency order. (Full column lists in section 3.1.)

```
users, roles, permissions (spatie tables)
staff_profiles            -- extends users: designation, department, doctor speciality, joining date
departments
patients
patient_documents (media)
opd_visits
appointments
doctor_schedules          -- weekly recurring availability per doctor
doctor_leaves             -- date-range leave, blocks slot generation
doctor_slot_overrides      -- optional: ad-hoc extra/blocked slots
rooms
room_types                -- General, Semi-Private, Private, ICU
room_allocations
admissions (hospitalizations)
vitals_logs
prescriptions
prescription_items
medicines
medicine_categories
medicine_batches          -- batch no, expiry, purchase price, MRP
pharmacy_purchases
pharmacy_purchase_items
pharmacy_sales
pharmacy_sale_items
stock_ledger              -- immutable in/out movement log
discharge_summaries
invoices
invoice_items
payments
leave_types
leave_requests
salary_structures
payslips
attendance                -- optional, for staff daily check-in/out
notifications (Laravel default)
activity_log (spatie default)
settings                  -- hospital name, address, logo, tax %, etc.
```

### 3.1 Key Table Definitions

**patients**
```
id, patient_code (unique, auto e.g. PT-000123), user_id (nullable, for portal login),
first_name, last_name, dob, gender, blood_group, phone, email, address,
emergency_contact_name, emergency_contact_phone, allergies (text),
guardian_name (for minors), photo, created_by, timestamps, soft deletes
```

**opd_visits**
```
id, patient_id, doctor_id, department_id, visit_date, token_number,
chief_complaint, vitals_snapshot (json), status (waiting|in_consultation|completed|cancelled),
consultation_fee, created_by, timestamps
```

**appointments**
```
id, patient_id, doctor_id, department_id, appointment_date, slot_start_time, slot_end_time,
status (booked|confirmed|completed|cancelled|no_show), booking_source (front_desk|online|phone),
reason, notes, created_by, timestamps
UNIQUE (doctor_id, appointment_date, slot_start_time)  -- prevent double-booking same slot
```

**doctor_schedules**
```
id, doctor_id, weekday (0-6), start_time, end_time, slot_duration_minutes,
max_patients_per_slot (default 1), is_active, timestamps
```

**doctor_leaves**
```
id, doctor_id, start_date, end_date, reason, status (pending|approved|rejected),
approved_by, timestamps
```
> Business rule (see section 6): any date range here **removes those dates from bookable
> slot generation** and auto-flags existing conflicting appointments for reschedule.

**rooms / room_types / room_allocations**
```
room_types: id, name, per_day_rate, description
rooms: id, room_type_id, room_number, floor, status (available|occupied|maintenance), capacity
room_allocations: id, room_id, admission_id, bed_number, allocated_from, allocated_to (nullable),
status (active|vacated), allocated_by
```

**admissions (hospitalization)**
```
id, patient_id, doctor_id (attending), admission_number (unique),
admission_date, admission_reason, diagnosis, room_allocation_id,
status (admitted|discharged|transferred), discharge_summary_id (nullable),
created_by, timestamps
```

**prescriptions / prescription_items**
```
prescriptions: id, patient_id, doctor_id, opd_visit_id (nullable), admission_id (nullable),
diagnosis_notes, advice, follow_up_date, timestamps
prescription_items: id, prescription_id, medicine_id, dosage (e.g. "1-0-1"),
duration_days, instructions (before/after food), quantity
```

**medicines / medicine_batches**
```
medicines: id, name, generic_name, category_id, manufacturer, unit (tablet/syrup/vial/strip),
reorder_level, hsn_code, is_active
medicine_batches: id, medicine_id, batch_no, expiry_date, purchase_price, mrp, quantity_in_stock,
supplier_name, purchased_at
```

**pharmacy_sales / pharmacy_sale_items**
```
pharmacy_sales: id, patient_id (nullable, walk-in allowed), prescription_id (nullable),
invoice_id, total_amount, discount, tax, paid_amount, payment_status, sold_by, timestamps
pharmacy_sale_items: id, sale_id, medicine_batch_id, quantity, unit_price, subtotal
```
> Selling always decrements `medicine_batches.quantity_in_stock` and writes a `stock_ledger` row.
> FEFO (First-Expiry-First-Out) batch selection recommended when auto-picking batches.

**invoices / invoice_items / payments**
```
invoices: id, invoice_number (unique), patient_id, invoice_type (opd|admission|pharmacy|misc),
opd_visit_id / admission_id / pharmacy_sale_id (nullable FKs), subtotal, discount, tax,
total_amount, paid_amount, balance_due, status (unpaid|partial|paid|refunded), created_by
invoice_items: id, invoice_id, description, quantity, unit_price, amount
payments: id, invoice_id, amount, mode (cash|card|upi|insurance), reference_no, received_by, paid_at
```

**leave_requests / leave_types / salary_structures / payslips**
```
leave_types: id, name (Casual, Sick, Earned...), max_days_per_year
leave_requests: id, staff_id, leave_type_id, start_date, end_date, reason,
status (pending|approved|rejected), approved_by, timestamps
salary_structures: id, staff_id, basic, hra, allowances, deductions_fixed, effective_from
payslips: id, staff_id, month, year, basic, allowances, deductions, leaves_deducted_amount,
net_pay, generated_at, status (draft|finalized|paid)
```

**discharge_summaries**
```
id, admission_id, final_diagnosis, treatment_summary, procedures_done, condition_on_discharge,
discharge_date, follow_up_instructions, medicines_on_discharge (json or linked prescription_id),
prepared_by (doctor), timestamps
```

---

## 4. Module Breakdown

### 4.1 OPD Module
- Patient walk-in registration (existing patient search by phone/code, or new registration inline).
- Generate daily **token number** per doctor (resets each day).
- Queue view for receptionist/nurse/doctor: waiting → in consultation → completed.
- Doctor consultation screen: vitals, complaint, diagnosis, prescription creation, follow-up date.
- Auto-generates OPD invoice on visit creation (consultation fee from doctor's fee setting).

### 4.2 Hospitalization / IPD Module
- Admit patient from OPD visit or directly.
- Allocate room/bed (see 4.7), track attending doctor, daily nursing notes, vitals log.
- Track ongoing charges (room rent per day, procedures, nursing charges) accumulating to a running invoice.
- Transfer between rooms (creates new `room_allocations` row, closes old one).
- Discharge triggers **Discharge Summary** creation (4.8) and finalizes the invoice.

### 4.3 Prescription & Medicine
- Doctor creates prescription during OPD visit or admission round.
- Prescription line items reference `medicines` (autocomplete/search).
- "Send to Pharmacy" action creates a pending pharmacy order the pharmacist can fulfill directly —
  this is the **link between doctor prescription and pharmacy dispensing** (see 4.9).
- Patient portal and printed prescription both render from the same data (PDF via dompdf).

### 4.4 User Roles
- CRUD for staff users, assign role(s), department, doctor-specific fields (speciality, consultation fee, qualification).
- Doctor-only extra fields: `speciality`, `consultation_fee`, `experience_years`, `registration_no`.

### 4.5 Patient Self-Service Portal
- Patient logs in (separate guard `patient` or same `users` table with `patient` role, linked via `patients.user_id`).
- Views: OPD visit history, admission history, prescriptions, invoices/payment status, upcoming appointments, discharge summaries, download PDF of any record.
- Can request a new appointment (goes in as `booking_source = online`, still respects doctor availability rules).

### 4.6 Reports
Minimum report set (all filterable by date range, exportable to Excel/PDF):
- **Patient report**: registrations over time, demographics, repeat vs new.
- **OPD report**: visits per doctor/department/day.
- **Hospitalization report**: admissions, avg length of stay, occupancy rate.
- **Pharmacy report**: stock valuation, fast/slow moving medicines, expiring-soon batches, sales by category.
- **Financial / gross collection report**: total billed, total collected, outstanding dues, payment-mode breakdown, department-wise revenue (OPD vs IPD vs Pharmacy).
- **Staff report**: attendance, leave balance, salary disbursed.
- **Doctor performance report**: patients seen, revenue generated, appointment no-show rate.

Build via a `ReportController` per domain + a shared `ExportService` wrapping Laravel Excel,
and a shared Blade/PDF layout for printable reports.

### 4.7 Room Management & Allocation
- Define `room_types` (rate card) and `rooms` (physical inventory, floor, status).
- Visual/table view of room occupancy (available / occupied / maintenance).
- Allocate a free room+bed to an admission; system prevents double-allocating an occupied bed.
- On discharge/transfer, room auto-flips back to `available` (with optional housekeeping/maintenance buffer status).

### 4.8 Discharge Summary & Hospitalization Records
- Structured discharge summary form (diagnosis, treatment given, procedures, condition, advice, follow-up, discharge medicines).
- Locks the admission record (read-only) once discharge is finalized; only Admin can reopen with audit log entry.
- Full admission record (vitals history, nursing notes, prescriptions, room transfer history, itemized bill) viewable/printable as one consolidated PDF.

### 4.9 Pharmacy Module (linked to prescriptions)
- **Direct dispensing from prescription**: pharmacist opens "Pending Prescriptions" queue, selects one,
  system pre-fills sale items from `prescription_items`, pharmacist confirms batch/quantity → creates
  `pharmacy_sale` + decrements stock + generates invoice, and marks prescription items as `dispensed`.
- Also supports **walk-in OTC sales** without a prescription.
- Stock management: purchases (goods received), batch/expiry tracking, low-stock alerts
  (compare `quantity_in_stock` vs `reorder_level`), expiry alerts (batches expiring within N days).
- **Bulk import via Excel**:
  - `Pharmacy > Stock > Import` page with drag-drop upload.
  - **"Download Sample Template"** button always visible next to the import button, generating a
    `.xlsx` with header row: `medicine_name, generic_name, category, manufacturer, unit, batch_no, expiry_date, purchase_price, mrp, quantity, reorder_level, supplier_name` and 2 example rows.
  - Import uses `maatwebsite/excel` with a dedicated `MedicinesImport` class implementing
    `ToModel`, `WithHeadingRow`, `WithValidation`, and `SkipsOnError` — invalid rows are collected
    and shown back to the user as a downloadable "error report" rather than failing the whole import.
  - Import is queued for files above a row-count threshold (e.g. >200 rows) to avoid timeouts.
- Pharmacy sales report and stock ledger report exportable to Excel/PDF.

### 4.10 Billing / Invoices
- Unified `invoices` table across OPD, IPD, and Pharmacy so gross collection reporting is simple (`SUM(paid_amount)` grouped by `invoice_type`).
- Partial payments supported (`payments` table, multiple rows per invoice).
- Printable invoice/receipt (PDF), with hospital letterhead from `settings`.

### 4.11 Appointment Booking
- Booking screen: choose department → doctor → date → available slots (generated from
  `doctor_schedules` minus already-booked slots minus `doctor_leaves` minus `doctor_slot_overrides`).
- Slot generation logic lives in a dedicated `SlotGeneratorService` (see section 6) — never compute
  ad hoc in controllers/views, so the same logic serves the front-desk booking screen, the patient
  portal, and any future API.
- Cancel/reschedule with reason capture; no-show marking by receptionist/doctor.
- Reminder notification (email, and SMS if a gateway is later integrated) sent X hours before appointment (queued job).

### 4.12 Leave & Salary Management
- Any staff (including doctors) applies for leave (`leave_requests`), routed to Admin/HR for approval.
- **Approving a doctor's leave for a date range must immediately**:
  1. Remove those dates from future slot generation (handled automatically since `SlotGeneratorService` checks `doctor_leaves` live — no separate step needed, but see section 6 for the edge case of *already-booked* appointments).
  2. Flag any existing `appointments` on those dates for that doctor as needing reschedule, and notify affected patients + receptionist.
- Salary: define `salary_structures` per staff; monthly payroll run generates `payslips`,
  auto-deducting unpaid leave days beyond allowed quota; Admin can finalize and mark paid;
  staff can view only their own payslips (`salary.view-own` permission).

---

## 5. Suggested Folder / Code Organization

```
app/
  Models/                     (Patient, Appointment, Admission, Medicine, ...)
  Http/Controllers/
    Admin/                    (staff, roles, settings)
    Reception/                (OPD, patient registration, appointments, room allocation)
    Doctor/                   (consultation, prescriptions, discharge summary)
    Pharmacy/                 (stock, sales, imports)
    Billing/                  (invoices, payments)
    Reports/                  (per-domain report controllers)
    Portal/                   (patient self-service)
    Staff/                    (leave requests, payslip view)
  Livewire/                   (interactive components: slot picker, pharmacy POS, queue board)
  Services/
    SlotGeneratorService.php
    BillingService.php
    StockService.php
    PdfService.php
    ExportService.php
  Imports/
    MedicinesImport.php
  Exports/
    MedicinesSampleExport.php
    ReportExport.php (generic, per-report config)
  Notifications/
    AppointmentReminder.php
    LeaveStatusChanged.php
    LowStockAlert.php
  Policies/                   (one per model, backed by Spatie permissions)
database/
  migrations/
  seeders/ (RolePermissionSeeder, DepartmentSeeder, DemoDataSeeder)
  factories/
resources/
  views/ (per-module blade folders, mirrors controllers)
routes/
  web.php (grouped by role middleware)
  api.php  (Sanctum, optional future mobile)
```

---

## 6. Critical Business Rule: Doctor Leave ⇒ No Booking

This is explicitly called out because it's easy to get wrong.

`SlotGeneratorService::availableSlots(doctor, date)`:
1. If `date` falls within **any approved** `doctor_leaves` row for that doctor → return empty slot list immediately (UI shows "Doctor unavailable on this date").
2. Otherwise generate candidate slots from `doctor_schedules` for that weekday.
3. Remove slots already at capacity in `appointments` (respecting `max_patients_per_slot`).
4. Remove slots blocked by `doctor_slot_overrides` (ad hoc blocks, e.g. doctor in surgery).
5. Return remaining slots.

Additionally:
- When a **leave request is approved** (not just applied — pending leave must NOT yet block booking),
  a job (`SyncDoctorLeaveWithAppointments`) runs to find existing `appointments` in that date range
  for that doctor and mark them `status = needs_reschedule`, firing a notification to the patient
  and to reception, rather than silently cancelling them.
- Booking form must always call the live service — never cache "available doctors" for more than
  the request lifecycle, since leave approvals must reflect instantly.

---

## 7. Build Phases (recommended order)

1. **Phase 0 — Foundation**: Laravel install, auth scaffolding, Spatie roles/permissions, base layout, settings table, department/staff CRUD.
2. **Phase 1 — Patients & OPD**: patient CRUD, OPD visit + token queue, consultation screen, basic prescription creation.
3. **Phase 2 — Appointments**: doctor schedules, `SlotGeneratorService`, booking UI (front-desk + portal), cancel/reschedule, reminders.
4. **Phase 3 — Pharmacy**: medicines, batches, stock ledger, purchase entry, Excel import + sample template, POS-style sale screen, link prescriptions → pending pharmacy queue.
5. **Phase 4 — Hospitalization**: rooms/room types, admission workflow, room allocation, vitals/nursing notes, discharge summary, consolidated record PDF.
6. **Phase 5 — Billing**: unified invoices across OPD/IPD/Pharmacy, payments, receipts.
7. **Phase 6 — Reports**: all reports in section 4.6, Excel/PDF export.
8. **Phase 7 — Patient Portal**: self-service views, downloads, online appointment request.
9. **Phase 8 — Leave & Payroll**: leave requests/approval, doctor-leave-blocks-booking integration, salary structures, payslip generation.
10. **Phase 9 — Hardening**: activity log on sensitive actions, policies/authorization audit, seed demo data, test coverage for slot generation and stock decrement logic (highest-risk business logic), performance pass (indexes on `appointments(doctor_id, appointment_date)`, `medicine_batches(medicine_id, expiry_date)`), backups/documentation.

Each phase should end with: migrations run clean on a fresh DB, seeders produce usable demo data, and a short manual test checklist (kept in `/docs/testing-checklist.md`) passes.

---

## 8. Non-Functional Requirements

- All money fields stored as integers (smallest currency unit, e.g. paise) or `decimal(12,2)` — pick one and be consistent; recommended: `decimal(12,2)`.
- Soft deletes on `patients`, `admissions`, `invoices` (never hard-delete medical/financial records).
- All destructive or sensitive actions (discharge finalize, invoice refund, stock adjustment, role change) logged via `spatie/laravel-activitylog`.
- Multi-branch ready: add nullable `branch_id` to core tables now even if only one branch exists at launch, to avoid a painful migration later.
- Timezone: store in UTC, display in hospital's configured local timezone from `settings`.
- File/document storage: patient documents and generated PDFs go through `spatie/laravel-medialibrary` on the `local` or `s3` disk, never public disk for medical documents.

---

## 9. Sample Excel Template Spec (Pharmacy Bulk Import)

Header row (exact column names, case-insensitive matching in importer):
```
medicine_name | generic_name | category | manufacturer | unit | batch_no | expiry_date | purchase_price | mrp | quantity | reorder_level | supplier_name
```
`ExportService`/`MedicinesSampleExport` should ship this with 2 filled example rows (e.g. Paracetamol
500mg, Amoxicillin 250mg) and column comments/notes row explaining accepted `unit` values and
`expiry_date` format (`YYYY-MM-DD`). The "Download Sample" button sits directly beside "Import" on
the pharmacy stock page at all times, not buried in a help page.

---

## 10. Definition of Done (per module)

A module is done when: migrations + models + policies exist, CRUD/UI works for every role that
needs it, at least one feature test covers the core happy path, the relevant report reflects the
module's data, and any cross-module linkage described in section 4 (e.g. prescription → pharmacy,
leave → appointment blocking) is verified with a manual test from the checklist.

---

## 11. Model Token & Credit Renewal Strategy

During the development process:
- **Quota & Token Exhaustion Handling**: If model tokens expire or API credits are depleted during execution, the system/agent must automatically check for auto-renewal options (including free tier / quota refresh) to maintain uninterrupted workflow.
- **Auto-Renewal & Resume**: Upon token/credit renewal, automatically resume the development process from the last completed build phase without dropping state or losing context.
- **State Persistence**: Keep progress documented across build phase checklists and test suites to enable seamless continuation after session or credit renewals.

