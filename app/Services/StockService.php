<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\StockLedger;
use Exception;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Dispense a medicine quantity using FEFO (First Expiry First Out) stock decrement.
     */
    public function dispenseMedicine(int $medicineId, int $quantityToDispense, string $referenceType = 'sale', ?int $referenceId = null, ?int $userId = null): array
    {
        return DB::transaction(function () use ($medicineId, $quantityToDispense, $referenceType, $referenceId, $userId) {
            $medicine = Medicine::findOrFail($medicineId);
            
            // Get batches ordered by expiry date (FEFO)
            $batches = MedicineBatch::where('medicine_id', $medicineId)
                ->where('quantity_in_stock', '>', 0)
                ->where('expiry_date', '>=', now()->toDateString())
                ->orderBy('expiry_date', 'asc')
                ->get();

            $totalAvailable = $batches->sum('quantity_in_stock');
            if ($totalAvailable < $quantityToDispense) {
                throw new Exception("Insufficient active stock for medicine: {$medicine->name}. Required: {$quantityToDispense}, Available: {$totalAvailable}");
            }

            $remainingNeeded = $quantityToDispense;
            $dispensedBatches = [];

            foreach ($batches as $batch) {
                if ($remainingNeeded <= 0) {
                    break;
                }

                $deductQty = min($batch->quantity_in_stock, $remainingNeeded);
                $batch->decrement('quantity_in_stock', $deductQty);

                StockLedger::create([
                    'medicine_id' => $medicineId,
                    'medicine_batch_id' => $batch->id,
                    'type' => 'out',
                    'quantity' => $deductQty,
                    'reference_type' => $referenceType,
                    'reference_id' => $referenceId,
                    'notes' => "Dispensed {$deductQty} units via FEFO",
                    'created_by' => $userId,
                ]);

                $dispensedBatches[] = [
                    'batch_id' => $batch->id,
                    'batch_no' => $batch->batch_no,
                    'unit_price' => $batch->mrp,
                    'quantity' => $deductQty,
                    'subtotal' => round($batch->mrp * $deductQty, 2),
                ];

                $remainingNeeded -= $deductQty;
            }

            return $dispensedBatches;
        });
    }

    /**
     * Receive new medicine batch stock (Goods Received / Purchase).
     */
    public function receiveStock(int $medicineId, array $batchData, ?int $userId = null): MedicineBatch
    {
        return DB::transaction(function () use ($medicineId, $batchData, $userId) {
            $batch = MedicineBatch::create([
                'medicine_id' => $medicineId,
                'batch_no' => $batchData['batch_no'],
                'expiry_date' => $batchData['expiry_date'],
                'purchase_price' => $batchData['purchase_price'],
                'mrp' => $batchData['mrp'],
                'quantity_in_stock' => $batchData['quantity'],
                'supplier_name' => $batchData['supplier_name'] ?? null,
                'purchased_at' => $batchData['purchased_at'] ?? now(),
            ]);

            StockLedger::create([
                'medicine_id' => $medicineId,
                'medicine_batch_id' => $batch->id,
                'type' => 'in',
                'quantity' => $batchData['quantity'],
                'reference_type' => 'purchase',
                'reference_id' => $batchData['purchase_id'] ?? null,
                'notes' => "Stock received - Batch {$batch->batch_no}",
                'created_by' => $userId,
            ]);

            return $batch;
        });
    }
}
