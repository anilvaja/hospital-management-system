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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $today = now()->toDateString();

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

        // 4. Receptionist Dashboard
        if ($user->hasRole('Receptionist')) {
            $todayVisits = OpdVisit::with(['patient', 'doctor'])->whereDate('visit_date', $today)->orderBy('token_number', 'asc')->get();
            $todayAppointments = Appointment::with(['patient', 'doctor'])->whereDate('appointment_date', $today)->orderBy('slot_start_time', 'asc')->get();
            
            return view('dashboards.receptionist', compact('todayVisits', 'todayAppointments'));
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

        return view('dashboard', compact('stats', 'recentVisits', 'recentAdmissions'));
    }
}
