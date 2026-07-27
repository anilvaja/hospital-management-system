<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\MedicineBatch;
use App\Models\OpdVisit;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 0. SaaS Global Master Super Admin (Redirect to SaaS Master Console if no active hospital context)
        if ($user->is_super_admin && !TenantContext::hasTenant()) {
            return redirect()->route('saas.admin.index');
        }

        $today = now()->toDateString();
        $twoDaysEnd = now()->addDays(2)->toDateString();

        // 1. Patient Portal
        if ($user->hasRole('Patient')) {
            return redirect()->route('portal.dashboard');
        }

        // 2. Doctor Dashboard
        if ($user->hasRole('Doctor')) {
            return redirect()->route('doctor.consultations.index');
        }

        // 3. Pharmacist Dashboard
        if ($user->hasRole('Pharmacist')) {
            return redirect()->route('pharmacy.pending-prescriptions');
        }

        // Common datasets for Admin & Receptionist:
        // A. Doctor Unavailability & Reschedule Conflict Alerts
        $doctorUnavailabilityAlerts = Appointment::with(['patient', 'doctor.staffProfile.department', 'department'])
            ->where(function ($query) use ($today) {
                $query->where('status', 'needs_reschedule')
                    ->orWhere(function ($sub) use ($today) {
                        $sub->whereDate('appointment_date', '>=', $today)
                            ->whereHas('doctor.doctorLeaves', function ($q) {
                                $q->where('status', 'approved')
                                    ->whereColumn('doctor_leaves.start_date', '<=', 'appointments.appointment_date')
                                    ->whereColumn('doctor_leaves.end_date', '>=', 'appointments.appointment_date');
                            });
                    });
            })
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('slot_start_time', 'asc')
            ->get();

        // B. Upcoming Next 2-Days Appointments in Accurate Time Slot Order
        $upcomingTwoDaysAppointments = Appointment::with(['patient', 'doctor.staffProfile.department', 'department'])
            ->whereBetween('appointment_date', [$today, $twoDaysEnd])
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('appointment_date', 'asc')
            ->orderBy('slot_start_time', 'asc')
            ->get();

        // C. Next Follow-Up Patients Details
        $nextFollowUpPatients = Prescription::with(['patient', 'doctor.staffProfile.department', 'opdVisit'])
            ->whereDate('follow_up_date', '>=', $today)
            ->orderBy('follow_up_date', 'asc')
            ->take(10)
            ->get();

        // 4. Receptionist Dashboard
        if ($user->hasRole('Receptionist')) {
            $todayVisits = OpdVisit::with(['patient', 'doctor'])->whereDate('visit_date', $today)->orderBy('token_number', 'asc')->get();
            $todayAppointments = Appointment::with(['patient', 'doctor'])->whereDate('appointment_date', $today)->orderBy('slot_start_time', 'asc')->get();
            
            return view('dashboards.receptionist', compact(
                'todayVisits', 
                'todayAppointments', 
                'doctorUnavailabilityAlerts', 
                'upcomingTwoDaysAppointments', 
                'nextFollowUpPatients'
            ));
        }

        // 5. Nurse Dashboard
        if ($user->hasRole('Nurse')) {
            $activeAdmissions = Admission::with(['patient', 'doctor', 'currentRoom.roomType', 'vitalsLogs'])->where('status', 'admitted')->get();
            $waitingOpd = OpdVisit::with(['patient', 'doctor'])->whereDate('visit_date', $today)->where('status', 'waiting')->get();

            return view('dashboards.nurse', compact('activeAdmissions', 'waitingOpd'));
        }

        // 6. Accountant Dashboard
        if ($user->hasRole('Accountant')) {
            $todayRevenue = Invoice::whereDate('created_at', $today)->sum('paid_amount');
            $todayBilled = Invoice::whereDate('created_at', $today)->sum('total_amount');
            $recentInvoices = Invoice::with(['patient', 'creator'])->orderBy('id', 'desc')->take(10)->get();
            $paymentsToday = Payment::with('invoice.patient')->whereDate('paid_at', $today)->get();

            return view('dashboards.accountant', compact('todayRevenue', 'todayBilled', 'recentInvoices', 'paymentsToday'));
        }

        // 7. Executive Admin / Super Admin Dashboard
        $stats = [
            'total_patients' => Patient::count(),
            'today_opd_visits' => OpdVisit::whereDate('visit_date', $today)->count(),
            'today_appointments' => Appointment::whereDate('appointment_date', $today)->count(),
            'active_admissions' => Admission::where('status', 'admitted')->count(),
            'today_revenue' => Invoice::whereDate('created_at', $today)->sum('paid_amount'),
            'low_stock_batches' => MedicineBatch::where('quantity_in_stock', '<=', 20)->count(),
        ];

        $recentVisits = OpdVisit::with(['patient', 'doctor'])->orderBy('id', 'desc')->take(5)->get();
        $recentAdmissions = Admission::with(['patient', 'doctor', 'currentRoom.roomType'])->where('status', 'admitted')->take(5)->get();

        return view('dashboard', compact(
            'stats', 
            'recentVisits', 
            'recentAdmissions', 
            'doctorUnavailabilityAlerts', 
            'upcomingTwoDaysAppointments', 
            'nextFollowUpPatients'
        ));
    }
}
