<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\BillingService;
use App\Services\PdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    protected BillingService $billingService;
    protected PdfService $pdfService;

    public function __construct(BillingService $billingService, PdfService $pdfService)
    {
        $this->billingService = $billingService;
        $this->pdfService = $pdfService;
    }

    public function index(Request $request)
    {
        $query = Invoice::with(['patient', 'creator']);

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where('invoice_number', 'like', "%{$s}%")
                ->orWhereHas('patient', function ($q) use ($s) {
                    $q->where('first_name', 'like', "%{$s}%")->orWhere('last_name', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%");
                });
        }

        if ($request->filled('type')) {
            $query->where('invoice_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $invoices = $query->orderBy('id', 'desc')->paginate(15);

        return view('billing.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'items', 'payments.receiver', 'creator']);

        return view('billing.invoices.show', compact('invoice'));
    }

    public function recordPayment(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:' . $invoice->balance_due,
            'mode' => 'required|in:cash,card,upi,insurance,bank_transfer',
            'reference_no' => 'nullable|string|max:100',
        ]);

        $this->billingService->recordPayment(
            $invoice,
            (float) $validated['amount'],
            $validated['mode'],
            $validated['reference_no'] ?? null,
            Auth::id()
        );

        return back()->with('success', 'Payment of ' . number_format($validated['amount'], 2) . ' recorded successfully!');
    }

    public function downloadPdf(Invoice $invoice)
    {
        return $this->pdfService->generateInvoicePdf($invoice);
    }
}
