# Hospital Management System (HMS)

[![Laravel](https://img.shields.io/badge/Laravel-11.x%2F13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green.style=for-the-badge)](LICENSE)

A comprehensive, production-ready **Hospital Management System (HMS)** built with **Laravel**, **Blade**, **Alpine.js**, and **Tailwind CSS**. The application covers the entire lifecycle of hospital operations—from OPD token queues and doctor consultations to IPD room management, FEFO pharmacy dispensing, unified billing, staff payroll, and a patient self-service portal.

---

## 🚀 Key Modules & Features

### 1. 🔐 Role-Based Access Control (RBAC)
- Powered by `spatie/laravel-permission` with granular permission checks across all modules.
- Pre-configured roles: **Super Admin**, **Admin**, **Receptionist**, **Doctor**, **Nurse**, **Pharmacist**, **Accountant**, and **Patient**.

### 2. 🩺 Outpatient Department (OPD)
- Quick patient lookup or inline registration.
- Daily sequential **token generation** per doctor.
- Real-time consultation queue management (`Waiting` → `In Consultation` → `Completed`).
- Consultation room dashboard for doctors: record vitals, chief complaints, diagnosis notes, and generate prescriptions.
- Automatic OPD invoice generation with configured consultation fees.

### 3. 📅 Smart Appointment & Slot Engine
- Dynamic slot generation via `SlotGeneratorService` based on doctor schedules and slot durations.
- **Automatic Leave Protection**: Approved doctor leaves dynamically block slot generation and flag conflicting appointments for rescheduling.
- Support for booking sources: Front desk, online patient portal, and phone calls.

### 4. 🏥 Hospitalization (IPD) & Bed Management
- Interactive room grid displaying room categories (General Ward, Deluxe Private, ICU), floor numbers, capacity, and bed status.
- Bed allocation, transfer history tracking, and patient admission workflow.
- In-patient vitals logging and daily nursing care notes.
- Discharge summary creation with automatic room status liberation and record locking.

### 5. 💊 Pharmacy & FEFO Stock Management
- **Prescription Syncing**: Pharmacists dispense medicines directly from pending doctor prescriptions.
- Support for walk-in OTC pharmacy sales.
- Batch-level tracking with First-Expiry-First-Out (**FEFO**) auto-selection, purchase prices, MRP, and expiry dates.
- Bulk stock import via **Excel (`.xlsx`)** with a downloadable sample template and error report handling.
- Low-stock and expiring-batch alerts.

### 6. 💳 Unified Billing & Payments
- Centralized billing table consolidating OPD consultations, IPD stays/procedures, and Pharmacy sales.
- Support for partial payments, payment modes (Cash, Card, UPI, Insurance), and automatic balance calculation.
- Printable PDF invoices and receipts customized with hospital letterhead settings.

### 7. 👥 Staff Payroll & Leave Management
- Staff leave application and multi-level approval workflows.
- Salary structure definition per staff member (Basic, HRA, Allowances, Fixed Deductions).
- Monthly bulk payroll generator calculating unpaid leave deductions and producing individual PDF payslips.

### 8. 🌐 Patient Self-Service Portal
- Dedicated portal for registered patients (`/portal/dashboard`).
- View medical history, past OPD visits, IPD admissions, prescriptions, and billing receipts.
- Download PDF copies of prescriptions, discharge summaries, and invoices.
- Request appointments online with real-time doctor availability checks.

### 9. 📊 Analytics & Reporting
- Exportable reports (Excel & PDF) for Financial collection breakdown, OPD visit counts, and Pharmacy stock/sales valuation.

### 10. 🛡️ Audit Trails & Security
- All sensitive financial, medical, and status changes are logged using `spatie/laravel-activitylog`.

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Framework** | Laravel 11.x / 13.x |
| **Language** | PHP 8.3+ |
| **Frontend** | Blade, Alpine.js, Tailwind CSS, Vite |
| **Database** | MySQL 8+ / MariaDB / SQLite |
| **Role Management** | `spatie/laravel-permission` |
| **Audit Logging** | `spatie/laravel-activitylog` |
| **Media & Files** | `spatie/laravel-medialibrary` |
| **PDF Exports** | `barryvdh/laravel-dompdf` |
| **Excel Import/Export** | `maatwebsite/excel` (Laravel Excel) |

---

## 💻 Installation & Setup

Follow these steps to set up the project locally:

### 1. Prerequisites
Ensure you have the following installed on your system:
- **PHP** >= 8.3 with extensions (`mbstring`, `pdo`, `xml`, `gd`, `sqlite3` or `mysqli`)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **NPM**

### 2. Clone the Repository
```bash
git clone https://github.com/your-username/hospital-management-system.git
cd hospital-management-system
```

### 3. Install Dependencies
```bash
composer install
npm install
```

### 4. Environment Configuration
Copy the example environment file and generate the application encryption key:
```bash
cp .env.example .env
php artisan key:generate
```

Configure your database connection in `.env`:
```env
DB_CONNECTION=sqlite
# Or for MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=hms_db
# DB_USERNAME=root
# DB_PASSWORD=secret
```

### 5. Run Database Migrations & Seeders
Run the database migrations along with the seeders to populate initial roles, permissions, settings, and demo data:
```bash
php artisan migrate --seed
```

### 6. Link Storage Directory
Create the symbolic link for uploaded documents and media:
```bash
php artisan storage:link
```

### 7. Build Frontend Assets & Start Server
You can launch the full development environment (Vite + Laravel server + Queue worker) with:
```bash
npm run build
php artisan serve
```
*Or run all development processes concurrently using:*
```bash
composer run dev
```

The application will be accessible at [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 🔑 Demo Accounts & Credentials

The seeders (`RolePermissionSeeder` & `DemoDataSeeder`) automatically set up the following demo accounts (Default Password for all accounts: `password`):

| Role | Name | Email | Default Password |
|---|---|---|---|
| **Super Admin** | System Admin | `admin@hospital.com` | `password` |
| **Receptionist** | Sarah Jenkins | `reception@hospital.com` | `password` |
| **Doctor (Cardiology)** | Dr. Robert Smith | `dr.smith@hospital.com` | `password` |
| **Doctor (Orthopedics)** | Dr. Emily Adams | `dr.adams@hospital.com` | `password` |
| **Nurse** | Clara Barton | `nurse@hospital.com` | `password` |
| **Pharmacist** | Mark Vance | `pharmacist@hospital.com` | `password` |
| **Accountant** | David Miller | `accountant@hospital.com` | `password` |
| **Patient** | John Doe | `patient@hospital.com` | `password` |

---

## 🧪 Testing

Run the test suite with Artisan:

```bash
php artisan test
```

---

## 📁 Key Project Structure

```
hospital-management-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/         # Staff, Payroll, Activity Logs
│   │   ├── Billing/       # Invoices & Payments
│   │   ├── Doctor/        # Consultations & Prescriptions
│   │   ├── Hospitalization/ # IPD Admissions & Room Allocations
│   │   ├── Pharmacy/      # Stock, Dispensing & Excel Imports
│   │   ├── Portal/        # Patient Self-Service Portal
│   │   ├── Reception/     # Patient Registration, OPD & Appointments
│   │   └── Reports/       # Financial, OPD, & Pharmacy Reports
│   ├── Imports/           # MedicinesImport (Excel importer)
│   ├── Models/            # 33 Eloquent Models (Patient, Admission, Invoice, etc.)
│   └── Services/          # SlotGeneratorService, StockService, BillingService, PdfService
├── database/
│   ├── migrations/        # Database schema migrations
│   └── seeders/           # RolePermissionSeeder & DemoDataSeeder
├── resources/
│   └── views/             # Blade layout & module view templates
├── routes/
│   ├── web.php            # Application web routes grouped by role
│   └── auth.php           # Laravel Breeze authentication routes
└── HMS.md                 # Detailed Master Specification Document
```

---

## 📄 License

This project is open-sourced software licensed under the [MIT License](LICENSE).
