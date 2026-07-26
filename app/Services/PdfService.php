<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Invoice;
use App\Models\Prescription;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function generatePrescriptionPdf(Prescription $prescription)
    {
        $prescription->load(['patient', 'doctor.staffProfile.department', 'opdVisit', 'admission', 'items.medicine']);
        $setting = Setting::first() ?? new Setting();

        $pdf = Pdf::loadView('pdf.prescription', [
            'prescription' => $prescription,
            'setting' => $setting,
        ]);

        return $pdf->download("Prescription-{$prescription->id}.pdf");
    }

    public function generateInvoicePdf(Invoice $invoice)
    {
        $invoice->load(['patient', 'items', 'payments', 'creator']);
        $setting = Setting::first() ?? new Setting();

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'setting' => $setting,
        ]);

        return $pdf->download("Invoice-{$invoice->invoice_number}.pdf");
    }

    public function generateDischargeSummaryPdf(Admission $admission)
    {
        $admission->load(['patient', 'doctor.staffProfile', 'dischargeSummary', 'vitalsLogs', 'roomAllocations.room.roomType', 'invoice.items']);
        $setting = Setting::first() ?? new Setting();

        $pdf = Pdf::loadView('pdf.discharge_summary', [
            'admission' => $admission,
            'setting' => $setting,
        ]);

        return $pdf->download("Discharge-Summary-{$admission->admission_number}.pdf");
    }
}
