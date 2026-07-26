<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockLedger;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    protected StockService $stockService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->stockService = new StockService();
        $this->seed();
    }

    public function test_dispense_medicine_decrements_stock_via_fefo_and_creates_stock_ledger(): void
    {
        $medicine = Medicine::first();
        $initialStock = $medicine->total_stock;

        $dispensedBatches = $this->stockService->dispenseMedicine($medicine->id, 5, 'sale', 100);

        $this->assertNotEmpty($dispensedBatches);
        $this->assertEquals(5, collect($dispensedBatches)->sum('quantity'));
        $this->assertEquals($initialStock - 5, $medicine->fresh()->total_stock);

        // Assert Stock Ledger row
        $this->assertDatabaseHas('stock_ledger', [
            'medicine_id' => $medicine->id,
            'type' => 'out',
            'quantity' => 5,
            'reference_type' => 'sale',
            'reference_id' => 100,
        ]);
    }
}
