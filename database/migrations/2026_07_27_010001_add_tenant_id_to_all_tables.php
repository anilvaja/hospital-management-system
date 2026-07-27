<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected array $tables = [
        'users',
        'departments',
        'staff_profiles',
        'patients',
        'opd_visits',
        'appointments',
        'doctor_schedules',
        'doctor_leaves',
        'doctor_slot_overrides',
        'rooms',
        'room_types',
        'room_allocations',
        'admissions',
        'vitals_logs',
        'discharge_summaries',
        'medicines',
        'medicine_categories',
        'medicine_batches',
        'stock_ledgers',
        'prescriptions',
        'prescription_items',
        'invoices',
        'invoice_items',
        'payments',
        'pharmacy_sales',
        'pharmacy_sale_items',
        'pharmacy_purchases',
        'pharmacy_purchase_items',
        'payslips',
        'salary_structures',
        'leave_requests',
        'leave_types',
        'settings',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'tenant_id')) {
                        $table->foreignId('tenant_id')
                              ->nullable()
                              ->after('id')
                              ->constrained('tenants')
                              ->nullOnDelete();
                    }
                });
            }
        }

        // Add is_super_admin column to users table for SaaS admin
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_super_admin')->default(false)->after('email');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tenant_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['tenant_id']);
                    $table->dropColumn('tenant_id');
                });
            }
        }

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_super_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_super_admin');
            });
        }
    }
};
