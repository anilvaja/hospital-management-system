<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name')->default('Central Hospital & Medical Center');
            $table->string('hospital_email')->default('info@centralhospital.com');
            $table->string('hospital_phone')->default('+1 (555) 019-2834');
            $table->text('hospital_address')->nullable();
            $table->string('logo_path')->nullable();
            $table->decimal('tax_percentage', 5, 2)->default(18.00);
            $table->string('currency_symbol')->default('₹');
            $table->string('currency_code')->default('INR');
            $table->string('timezone')->default('UTC');
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('designation')->nullable();
            $table->string('speciality')->nullable(); // For doctors e.g. Cardiology, Orthopedics
            $table->decimal('consultation_fee', 10, 2)->default(0.00);
            $table->string('qualification')->nullable();
            $table->integer('experience_years')->default(0);
            $table->string('registration_no')->nullable(); // Medical council registration
            $table->string('phone')->nullable();
            $table->date('joining_date')->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('settings');
    }
};
