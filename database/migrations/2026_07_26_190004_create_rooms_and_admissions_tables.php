<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. General Ward, Semi-Private, Private, ICU
            $table->decimal('per_day_rate', 10, 2);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_type_id')->constrained()->cascadeOnDelete();
            $table->string('room_number');
            $table->string('floor')->default('1st Floor');
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->integer('capacity')->default(1);
            $table->timestamps();
        });

        Schema::create('discharge_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admission_id')->nullable(); // linked after admission creation
            $table->text('final_diagnosis')->nullable();
            $table->text('treatment_summary')->nullable();
            $table->text('procedures_done')->nullable();
            $table->string('condition_on_discharge')->nullable();
            $table->dateTime('discharge_date');
            $table->text('follow_up_instructions')->nullable();
            $table->json('medicines_on_discharge')->nullable();
            $table->foreignId('prepared_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('admission_number')->unique(); // e.g. ADM-000101
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete(); // Attending doctor
            $table->dateTime('admission_date');
            $table->text('admission_reason')->nullable();
            $table->text('diagnosis')->nullable();
            $table->foreignId('current_room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->enum('status', ['admitted', 'discharged', 'transferred'])->default('admitted');
            $table->foreignId('discharge_summary_id')->nullable()->constrained('discharge_summaries')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('room_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admission_id')->constrained()->cascadeOnDelete();
            $table->string('bed_number')->default('Bed-1');
            $table->dateTime('allocated_from');
            $table->dateTime('allocated_to')->nullable();
            $table->enum('status', ['active', 'vacated'])->default('active');
            $table->foreignId('allocated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('vitals_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admission_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('opd_visit_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('blood_pressure')->nullable(); // e.g. 120/80
            $table->decimal('pulse_rate', 5, 2)->nullable(); // bpm
            $table->decimal('temperature', 5, 2)->nullable(); // °F
            $table->decimal('spo2', 5, 2)->nullable(); // %
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vitals_logs');
        Schema::dropIfExists('room_allocations');
        Schema::dropIfExists('admissions');
        Schema::dropIfExists('discharge_summaries');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('room_types');
    }
};
