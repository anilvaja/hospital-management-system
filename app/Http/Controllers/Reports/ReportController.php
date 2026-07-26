<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Invoice;
use App\Models\MedicineBatch;
use App\Models\OpdVisit;
use App\Models\Payment;
use App\Models\PharmacySale;
use App\Models\User;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function financial(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $totalBilled = Invoice::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->sum('total_amount');
        $totalCollected = Payment::whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->sum('amount');
        $totalOutstanding = Invoice::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])->sum('balance_due');

        $byType = Invoice::selectRaw('invoice_type, SUM(total_amount) as total_billed, SUM(paid_amount) as total_collected')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('invoice_type')
            ->get();

        $byMode = Payment::selectRaw('mode, SUM(amount) as total')
            ->whereBetween('paid_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('mode')
            ->get();

        return view('reports.financial', compact('startDate', 'endDate', 'totalBilled', 'totalCollected', 'totalOutstanding', 'byType', 'byMode'));
    }

    public function opd(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $visits = OpdVisit::with(['patient', 'doctor.staffProfile.department'])
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->orderBy('visit_date', 'desc')
            ->get();

        $doctorStats = OpdVisit::selectRaw('doctor_id, COUNT(*) as total_visits, SUM(consultation_fee) as revenue')
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->groupBy('doctor_id')
            ->with('doctor')
            ->get();

        return view('reports.opd', compact('startDate', 'endDate', 'visits', 'doctorStats'));
    }

    public function pharmacy(Request $request)
    {
        $totalStockValuation = MedicineBatch::sum(\DB::raw('quantity_in_stock * mrp'));
        $expiringBatches = MedicineBatch::with('medicine')
            ->where('expiry_date', '<=', now()->addMonths(3)->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $lowStockBatches = MedicineBatch::with('medicine')
            ->where('quantity_in_stock', '<=', 20)
            ->get();

        return view('reports.pharmacy', compact('totalStockValuation', 'expiringBatches', 'lowStockBatches'));
    }
}
