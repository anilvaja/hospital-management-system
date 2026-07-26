<?php

namespace App\Http\Controllers\Pharmacy;

use App\Exports\MedicinesSampleExport;
use App\Exports\MedicinesStockExport;
use App\Http\Controllers\Controller;
use App\Imports\MedicinesImport;
use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\MedicineCategory;
use App\Models\PharmacyPurchase;
use App\Models\PharmacySale;
use App\Models\PharmacySaleItem;
use App\Models\Prescription;
use App\Services\BillingService;
use App\Services\StockService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PharmacyController extends Controller
{
    protected StockService $stockService;
    protected BillingService $billingService;

    public function __construct(StockService $stockService, BillingService $billingService)
    {
        $this->stockService = $stockService;
        $this->billingService = $billingService;
    }

    public function stockIndex(Request $request)
    {
        $query = Medicine::with(['category', 'batches']);

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where('name', 'like', "%{$s}%")->orWhere('generic_name', 'like', "%{$s}%");
        }

        $medicines = $query->orderBy('name')->paginate(15);
        $categories = MedicineCategory::orderBy('name')->get();

        return view('pharmacy.stock.index', compact('medicines', 'categories'));
    }

    public function pendingPrescriptions()
    {
        $prescriptions = Prescription::with(['patient', 'doctor', 'items.medicine.activeBatches'])
            ->where('pharmacy_status', 'pending')
            ->orderBy('id', 'asc')
            ->get();

        return view('pharmacy.pending_prescriptions', compact('prescriptions'));
    }

    public function dispensePrescription(Request $request, Prescription $prescription)
    {
        try {
            $dispensedSaleItems = [];
            $totalSaleAmount = 0;

            foreach ($prescription->items as $item) {
                if ($item->is_dispensed) continue;

                $batches = $this->stockService->dispenseMedicine(
                    $item->medicine_id,
                    $item->quantity,
                    'prescription_dispensation',
                    $prescription->id,
                    Auth::id()
                );

                foreach ($batches as $b) {
                    $dispensedSaleItems[] = [
                        'medicine_batch_id' => $b['batch_id'],
                        'quantity' => $b['quantity'],
                        'unit_price' => $b['unit_price'],
                        'subtotal' => $b['subtotal'],
                        'description' => "{$item->medicine->name} (Batch: {$b['batch_no']})",
                    ];
                    $totalSaleAmount += $b['subtotal'];
                }

                $item->update(['is_dispensed' => true]);
            }

            // Create Pharmacy Sale
            $sale = PharmacySale::create([
                'patient_id' => $prescription->patient_id,
                'prescription_id' => $prescription->id,
                'total_amount' => $totalSaleAmount,
                'paid_amount' => $totalSaleAmount,
                'payment_status' => 'paid',
                'sold_by' => Auth::id(),
            ]);

            foreach ($dispensedSaleItems as $ds) {
                PharmacySaleItem::create([
                    'sale_id' => $sale->id,
                    'medicine_batch_id' => $ds['medicine_batch_id'],
                    'quantity' => $ds['quantity'],
                    'unit_price' => $ds['unit_price'],
                    'subtotal' => $ds['subtotal'],
                ]);
            }

            // Create Pharmacy Invoice
            $invoice = $this->billingService->createInvoice([
                'patient_id' => $prescription->patient_id,
                'invoice_type' => 'pharmacy',
                'pharmacy_sale_id' => $sale->id,
                'discount' => 0,
                'tax' => round($totalSaleAmount * 0.18, 2),
            ], array_map(fn($item) => [
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
            ], $dispensedSaleItems), Auth::id());

            // Mark invoice paid
            $this->billingService->recordPayment($invoice, $invoice->total_amount, 'cash', 'PHARMACY-POS', Auth::id());

            $sale->update(['invoice_id' => $invoice->id]);
            $prescription->update(['pharmacy_status' => 'dispensed']);

            return redirect()->route('pharmacy.pending-prescriptions')
                ->with('success', "Prescription #{$prescription->id} dispensed successfully! Sale Invoice #{$invoice->invoice_number} generated & paid.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $import = new MedicinesImport();
        Excel::import($import, $request->file('excel_file'));

        if ($import->errors()->isNotEmpty()) {
            return back()->with('warning', 'Medicines imported with some row errors: ' . $import->errors()->first()->getMessage());
        }

        $created = $import->getCreatedCount();
        $updated = $import->getUpdatedCount();

        $message = "Pharmacy stock processed successfully! ({$created} new batch(es) added, {$updated} existing batch(es) updated)";

        return back()->with('success', $message);
    }

    public function downloadSampleTemplate()
    {
        return Excel::download(new MedicinesSampleExport, 'pharmacy_stock_import_sample.xlsx');
    }

    public function exportStock()
    {
        return Excel::download(new MedicinesStockExport, 'pharmacy_stock_export_' . date('Y-m-d') . '.xlsx');
    }
}
