<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;

class BillingService
{
    /**
     * Generate a new unified invoice with auto-generated invoice number.
     */
    public function createInvoice(array $invoiceData, array $items = [], ?int $userId = null): Invoice
    {
        $year = date('Y');
        $count = Invoice::whereYear('created_at', $year)->withTrashed()->count() + 1;
        $invoiceNumber = sprintf('INV-%s-%05d', $year, $count);

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += ($item['quantity'] * $item['unit_price']);
        }

        $discount = $invoiceData['discount'] ?? 0;
        $tax = $invoiceData['tax'] ?? 0;
        $totalAmount = max(0, $subtotal - $discount + $tax);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'patient_id' => $invoiceData['patient_id'],
            'invoice_type' => $invoiceData['invoice_type'], // opd, admission, pharmacy, misc
            'opd_visit_id' => $invoiceData['opd_visit_id'] ?? null,
            'admission_id' => $invoiceData['admission_id'] ?? null,
            'pharmacy_sale_id' => $invoiceData['pharmacy_sale_id'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total_amount' => $totalAmount,
            'paid_amount' => 0.00,
            'balance_due' => $totalAmount,
            'status' => 'unpaid',
            'created_by' => $userId,
        ]);

        foreach ($items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'amount' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return $invoice;
    }

    /**
     * Record a payment against an existing invoice.
     */
    public function recordPayment(Invoice $invoice, float $amount, string $mode = 'cash', ?string $referenceNo = null, ?int $userId = null): Payment
    {
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'mode' => $mode,
            'reference_no' => $referenceNo,
            'paid_at' => now(),
            'received_by' => $userId,
        ]);

        $newPaidAmount = $invoice->paid_amount + $amount;
        $newBalanceDue = max(0, $invoice->total_amount - $newPaidAmount);

        $status = 'partial';
        if ($newBalanceDue <= 0.01) {
            $status = 'paid';
        } elseif ($newPaidAmount <= 0) {
            $status = 'unpaid';
        }

        $invoice->update([
            'paid_amount' => $newPaidAmount,
            'balance_due' => $newBalanceDue,
            'status' => $status,
        ]);

        return $payment;
    }
}
