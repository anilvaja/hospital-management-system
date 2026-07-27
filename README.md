# 🏥 Bharda Hospital Management System (HMS)

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)](https://alpinejs.dev)
[![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)](LICENSE)

A production-grade, full-featured **Hospital Management System (HMS)** engineered for **Bharda Hospital** (*Pipaliya Nagar, State Highway 31, Keshod, Junagadh, Gujarat*). Built on **Laravel 11**, **Blade**, **Alpine.js**, and **Tailwind CSS**, this platform unifies clinical operations, outpatient queues, inpatient hospitalization, pharmacy stock management, financial billing, staff payroll, audit logging, and patient self-service.

---

## 📋 Table of Contents

- [Overview](#-overview)
- [System Architecture & Tech Stack](#-system-architecture--tech-stack)
- [Key Modules & Capabilities](#-key-modules--capabilities)
  - [1. Role-Based Access Control (RBAC)](#1--role-based-access-control-rbac)
  - [2. Outpatient Department (OPD) & Token Engine](#2--outpatient-department-opd--token-engine)
  - [3. Smart Appointment Scheduling](#3--smart-appointment-scheduling)
  - [4. Inpatient Department (IPD) & Rooms Management](#4--inpatient-department-ipd--rooms-management)
  - [5. Pharmacy & FEFO Stock Import Options](#5--pharmacy--fefo-stock-import-options)
  - [6. Unified Billing & Payments](#6--unified-billing--payments)
  - [7. Staff Payroll & Leaves Management](#7--staff-payroll--leaves-management)
  - [8. Dynamic System Settings & Theme Branding](#8--dynamic-system-settings--theme-branding)
  - [9. Patient Self-Service Portal](#9--patient-self-service-portal)
  - [10. Analytics & Reporting](#10--analytics--reporting)
  - [11. Audit Logging & Security](#11--audit-logging--security)
- [Critical Business Logic & Services](#-critical-business-logic--services)
- [Project Directory Structure](#-project-directory-structure)
- [Installation & Setup Guide](#-installation--setup-guide)
- [Demo Credentials](#-demo-credentials)
- [Testing](#-testing)
- [License](#-license)

---

## 🌟 Overview

The **Bharda Hospital Management System** addresses end-to-end digital transformation for medium-to-large medical facilities. It replaces disconnected paper registers and isolated spreadsheets with a centralized, secure, multi-role web platform.

### Primary Objectives:
- **Streamline Patient Care**: Reduce OPD waiting times with automated daily token numbers and real-time consultation queues.
- **Ensure Medication Safety**: Enforce First-Expiry-First-Out (**FEFO**) inventory control, low-stock warnings, and direct doctor-to-pharmacy prescription dispensing.
- **Zero Double-Booking**: Prevent appointment conflicts using automated availability logic connected to doctor schedules, overrides, and approved leave records.
- **Unified Financial Operations**: Centralize billing across consultations, ward stays, surgical procedures, and pharmacy sales with itemized PDF receipt generation.

---

## 🏗️ System Architecture & Tech Stack

The system follows Laravel's MVC pattern extended with a dedicated **Service Layer** (`app/Services`) for domain-driven business logic.

```
┌────────────────────────────────────────────────────────────────────────┐
│                        Blade / Alpine.js UI                            │
└────────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│                     Laravel Middleware & Auth                          │
│        (Role / Permission Checks via spatie/laravel-permission)        │
└────────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│                          Controller Layer                              │
│  [Reception]  [Doctor]  [IPD]  [Pharmacy]  [Billing]  [Admin]  [Portal]│
└────────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│                            Service Layer                               │
│ SlotGeneratorService | StockService | BillingService | PdfService     │
└────────────────────────────────────────────────────────────────────────┘
                                   │
                                   ▼
┌────────────────────────────────────────────────────────────────────────┐
│                         Database & ORM Layer                           │
│                      MySQL 8 / MariaDB / SQLite                        │
└────────────────────────────────────────────────────────────────────────┘
```

### Technical Specifications:

| Layer | Component | Description |
|---|---|---|
| **Core Framework** | Laravel 11.x | Modern PHP web application framework |
| **Runtime Language** | PHP 8.3+ | High performance with strict type hints |
| **Frontend Stack** | Blade, Alpine.js, Tailwind CSS, Vite | Server-driven UI with reactive micro-components |
| **Database** | MySQL 8+ / SQLite | Relational database with full soft-delete support |
| **Role Management** | `spatie/laravel-permission` | RBAC with 8 default roles and granular permissions |
| **Audit Trails** | `spatie/laravel-activitylog` | Immutable tracking for sensitive financial/medical changes |
| **Media Library** | `spatie/laravel-medialibrary` | File management for patient documents and reports |
| **PDF Processing** | `barryvdh/laravel-dompdf` | Server-side PDF rendering for prescriptions, invoices, payslips |
| **Excel I/O** | `maatwebsite/excel` | Bulk stock import with validation and downloadable sample templates |

---

## ✨ Key Modules & Capabilities

### 1. 🔐 Role-Based Access Control (RBAC)
- Powered by `spatie/laravel-permission`.
- Supported roles: **Super Admin**, **Admin**, **Receptionist**, **Doctor**, **Nurse**, **Pharmacist**, **Accountant**, and **Patient**.
- Middleware protection on all routes using `@can` directives in Blade and `permission:*` routes.

### 2. 🩺 Outpatient Department (OPD) & Token Engine
- Quick patient search by code (`PT-XXXXXX`), phone number, or name; inline new patient registration.
- Daily auto-incrementing **token numbers** per doctor (resets every calendar day).
- Real-time consultation queue board (`Waiting` → `In Consultation` → `Completed`).
- Consultation workspace for doctors to record complaints, vitals snapshot, clinical diagnosis, and issue digital prescriptions.
- Automatic creation of OPD consultation fee invoices.

### 3. 📅 Smart Appointment Scheduling & Dashboard Operations
- **Real-Time Doctor Availability Check**: Driven by `SlotGeneratorService` to calculate candidate slots and validate doctor schedules prior to booking or rescheduling.
- **Approved Leave Protection**: Prevents booking appointments when a doctor is on approved leave (`DoctorLeave`), returning an instant validation error.
- **Prior Doctor Absence & Conflict Alert Banner**: Prominently flags any booked appointments on approved doctor leave dates or marked as `needs_reschedule` at the top of executive and receptionist dashboards.
- **Upcoming Next 2-Days Appointments Queue**: Real-time dashboard queue displaying appointments for Today and Tomorrow ordered strictly chronologically by `appointment_date ASC`, `slot_start_time ASC`. Includes interactive slot rescheduling controls.
- **Next Follow-Up Patients Details**: Dedicated dashboard card listing patients scheduled for upcoming follow-up visits (`follow_up_date >= today`) based on doctor digital prescriptions, complete with diagnosis notes and quick OPD token / booking actions.

### 4. 🏥 Inpatient Department (IPD) & Rooms Management
- **Room Types & Daily Tariff Rates**: Define customizable ward room categories (e.g. General Ward, Semi-Private, Private Deluxe, ICU) with custom per-day tariff billing rates (`per_day_rate`).
- **Visual Occupancy Matrix Grid**: Real-time room and bed status dashboard (`/hospitalization/rooms-grid`) displaying color-coded room availability (`Available`, `Occupied`, `Maintenance`).
- **Bed Allocation & Room Transfers**: Assign beds upon patient admission and record complete room transfer histories with automated billing adjustments.
- **Vitals & Nursing Timeline**: Track bed-side patient vital parameters (blood pressure, temperature, pulse, oxygen saturation) and nursing observation notes over time.
- **Discharge & Bed Liberation**: Instant discharge summary generation with automatic bed status liberation and record immutability.

### 5. 💊 Pharmacy & FEFO Stock Import Options
- **Bulk Excel/CSV Import (`.xlsx`)**: Upload large medicine inventories in bulk via `/pharmacy/stock/import` with automated row-by-row batch insertion.
- **Downloadable Sample Template**: Download a pre-formatted Excel sample template (`/pharmacy/stock/import-sample`) pre-filled with standard schema columns (`medicine_name`, `generic_name`, `category`, `manufacturer`, `unit`, `reorder_level`, `batch_no`, `expiry_date`, `purchase_price`, `mrp`, `quantity`, `supplier_name`).
- **Row Validation & Audit Logging**: Built-in validation checks row data for required fields, valid price formatting, and future expiry dates, logging all stock additions to `stock_ledgers`.
- **Stock Export**: Export live pharmacy stock levels to Excel (`/pharmacy/stock/export`) for physical stock audits.
- **Prescription Syncing & FEFO Engine**: Pharmacists convert doctor digital prescriptions into sales with single-click batch auto-selection based on First-Expiry-First-Out (**FEFO**).

### 6. 💳 Unified Billing & Payments
- Centralized invoice database spanning OPD consultations, IPD room/procedure charges, and Pharmacy sales.
- Partial payment recording with balance tracking.
- Multiple payment modes: Cash, Credit/Debit Card, UPI, and Insurance.
- Printable PDF invoices featuring dynamic hospital branding, address, and logo.

### 7. 👥 Staff Payroll & Leaves Management
- **Leaves Management System**: Complete employee leave request and approval portal (`/staff/leaves`).
- **Leave Quotas & Types**: Configurable leave categories (Casual Leave, Sick Leave, Earned Leave, Maternity Leave) with yearly quota limits (`max_days_per_year`).
- **Doctor Leave Engine Integration**: Approved doctor leaves automatically block consultation slot generation in `SlotGeneratorService` and flag existing bookings for rescheduling.
- **Salary Structure & Bulk Payroll**: Flexible salary structures (Basic Pay, HRA, Allowances, Fixed Deductions) with monthly bulk payroll generation and downloadable PDF payslips.

### 8. 🎨 Dynamic System Settings, Theme Branding & Department Management
- **Super Admin Customization Panel**: Centralized management interface (`/admin/settings`) accessible to Super Admin & Admin accounts.
- **Dynamic Department & Specialty Management**: Full CRUD management interface (`/admin/departments`) allowing Super Admin to create, edit, toggle active status, and remove medical departments (e.g. Cardiology, Orthopedics, Pediatrics, Neurology, Radiology) dynamically assigned to doctors and staff.
- **Dynamic Hospital Identity**: Update Hospital Name, Tagline/Subtitle, Email, Phone, and Address live without touching code or configuration files.
- **Custom Logo Upload**: Upload high-resolution PNG, SVG, or WebP hospital logos with live image previews and automatic fallback to default brand icons.
- **Theme Color Presets & Hex Pickers**: Choose from 6 curated theme color presets (*Emerald Medical*, *Clinical Indigo*, *Ocean Blue*, *Rose Care*, *Violet Modern*, *Deep Slate*) or select custom Hex colors for Primary Accent, Header/Sidebar background, and Secondary Accent.
- **Global UI & PDF Propagation**: Instant real-time theme rendering across navigation top bars, sidebars, guest pages, and all computer-generated PDFs (prescriptions, discharge summaries, payslips, invoices).
- **Financial & Regional Preferences**: Custom tax/GST rates (%), currency symbol (₹, $, €, £), currency code (INR, USD, EUR), and system timezone settings.

### 9. 🌐 Patient Self-Service Portal
- Dedicated web interface for registered patients (`/portal/dashboard`).
- View consultation history, past admissions, prescription history, and billing records.
- Download PDF copies of discharge summaries, prescriptions, and payment receipts.
- Online appointment booking with real-time slot selection.

### 10. 📊 Analytics & Reporting
- Comprehensive financial collection reports (grouped by OPD, IPD, and Pharmacy).
- OPD visit count analytics per doctor and department.
- Pharmacy inventory valuation and sales movement reports.

### 11. 🛡️ Audit Logging & Security
- Immutable audit log powered by `spatie/laravel-activitylog` for sensitive events (discharges, refunds, stock adjustments).

---

## ⚡ Critical Business Logic & Services

### `SlotGeneratorService.php`
- Calculates available time slots for a doctor on a target date.
- Checks approved doctor leaves (`doctor_leaves`) to prevent booking during absence.
- Filters out booked slots and slot overrides.

### `StockService.php` / `FEFO Engine`
- Automatically picks medicine batches sorted by earliest expiry date (`expiry_date ASC`).
- Decrements inventory stock upon dispensing and writes audit logs to `stock_ledger`.

### `BillingService.php`
- Handles total accumulation, discount logic, tax calculation, and payment status updates (`unpaid`, `partial`, `paid`).

---

## 📁 Project Directory Structure

```
hospital-management-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/             # Staff, Payroll, User & Activity Log Management
│   │   │   ├── Billing/           # Unified Invoices & Payment Recording
│   │   │   ├── Doctor/            # OPD Consultation Room & Prescriptions
│   │   │   ├── Hospitalization/   # IPD Room Grid, Admissions & Discharges
│   │   │   ├── Pharmacy/          # Stock Index, FEFO Dispensing & Excel Imports
│   │   │   ├── Portal/            # Patient Self-Service Dashboard & Booking
│   │   │   ├── Reception/         # Patient Registration, OPD & Slot Scheduling
│   │   │   └── Reports/           # Financial, OPD, and Pharmacy Analytics
│   ├── Imports/                   # MedicinesImport (Excel batch importer)
│   ├── Models/                    # 33 Eloquent Models (Patient, Admission, Invoice, etc.)
│   └── Services/                  # SlotGeneratorService, StockService, BillingService, PdfService
├── database/
│   ├── migrations/                # 28 Schema Migrations
│   └── seeders/                   # RolePermissionSeeder & DemoDataSeeder
├── resources/
│   └── views/                     # Blade Layouts, Partial Views & PDF Templates
├── routes/
│   ├── web.php                    # Web Routes Grouped by Role/Middleware
│   └── auth.php                   # Authentication Routes (Laravel Breeze)
└── HMS.md                         # Full Architecture Specification
```

---

## 💻 Installation & Setup Guide

### 1. Requirements
- **PHP** >= 8.3 with extensions (`mbstring`, `pdo`, `xml`, `gd`, `sqlite3` or `mysqli`)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **NPM**

### 2. Step-by-Step Setup

```bash
# 1. Clone the repository
git clone https://github.com/your-username/hospital-management-system.git
cd hospital-management-system

# 2. Install PHP and Node dependencies
composer install
npm install

# 3. Configure Environment File
cp .env.example .env
php artisan key:generate

# 4. Set up your database connection in .env (SQLite example):
# DB_CONNECTION=sqlite

# 5. Run Migrations & Seed Default Data
php artisan migrate --seed

# 6. Create Storage Link for Media / Documents
php artisan storage:link

# 7. Build Assets & Start Local Server
npm run build
php artisan serve
```

Access the application at [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## 🔑 Demo Credentials

All seeded demo accounts use the standard password: `password`

| Role | Name | Email | Password |
|---|---|---|---|
| **Super Admin & Doctor (Pediatrics)** | Dr. Jignesh Bharda, MD | `dr.jignesh@bhardahospital.com` | `password` |
| **Super Admin** | System Admin | `admin@bhardahospital.com` | `password` |
| **Doctor (Cardiology)** | Dr. Rajesh Sharma, MD | `dr.sharma@bhardahospital.com` | `password` |
| **Doctor (Orthopedics)** | Dr. Priya Patel, MS | `dr.patel@bhardahospital.com` | `password` |
| **Receptionist** | Sunita Verma | `reception@bhardahospital.com` | `password` |
| **Nurse** | Nurse Ananya Roy | `nurse@bhardahospital.com` | `password` |
| **Pharmacist** | Amit Shah | `pharmacist@bhardahospital.com` | `password` |
| **Accountant** | Suresh Joshi | `accountant@bhardahospital.com` | `password` |
| **Patient** | Rahul Mehta | `patient@bhardahospital.com` | `password` |

---

## 🧪 Testing

Execute the automated test suite using Artisan:

```bash
php artisan test
```

---

## 📄 License

This application is open-sourced software licensed under the [MIT License](LICENSE).

