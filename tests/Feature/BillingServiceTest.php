<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected BillingService $billingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->billingService = new BillingService();
        $this->seed();
    }

    public function test_create_invoice_and_record_payment(): void
    {
        $patient = Patient::first();

        $invoice = $this->billingService->createInvoice([
            'patient_id' => $patient->id,
            'invoice_type' => 'opd',
            'discount' => 50.00,
            'tax' => 18.00,
        ], [
            [
                'description' => 'Cardiology Consultation Fee',
                'quantity' => 1,
                'unit_price' => 500.00,
            ]
        ]);

        $this->assertNotNull($invoice->invoice_number);
        $this->assertEquals(468.00, $invoice->total_amount); // 500 - 50 + 18
        $this->assertEquals('unpaid', $invoice->status);

        // Record partial payment
        $this->billingService->recordPayment($invoice, 200.00, 'cash');
        $this->assertEquals('partial', $invoice->fresh()->status);
        $this->assertEquals(268.00, $invoice->fresh()->balance_due);

        // Record full remaining payment
        $this->billingService->recordPayment($invoice->fresh(), 268.00, 'upi');
        $this->assertEquals('paid', $invoice->fresh()->status);
        $this->assertEquals(0.00, $invoice->fresh()->balance_due);
    }
}
