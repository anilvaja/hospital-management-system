<?php

namespace App\Imports;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\MedicineCategory;
use App\Models\StockLedger;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class MedicinesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    protected int $createdCount = 0;
    protected int $updatedCount = 0;

    public function model(array $row)
    {
        $medicineName = trim($row['medicine_name'] ?? '');
        $batchNo = trim((string) ($row['batch_no'] ?? ''));

        if (empty($medicineName) || empty($batchNo)) {
            return null;
        }

        $categoryName = trim($row['category'] ?? 'General');
        $category = MedicineCategory::firstOrCreate(['name' => $categoryName ?: 'General']);

        $genericName = !empty($row['generic_name']) ? trim($row['generic_name']) : null;
        $manufacturer = !empty($row['manufacturer']) ? trim($row['manufacturer']) : null;
        $unit = !empty($row['unit']) ? strtolower(trim($row['unit'])) : 'tablet';
        $reorderLevel = isset($row['reorder_level']) && is_numeric($row['reorder_level']) ? (int) $row['reorder_level'] : 10;

        $expiryDate = $this->transformDate($row['expiry_date'] ?? null);
        $purchasePrice = (float) ($row['purchase_price'] ?? 0);
        $mrp = (float) ($row['mrp'] ?? 0);
        $newQuantity = (int) ($row['quantity'] ?? 0);
        $supplierName = !empty($row['supplier_name']) ? trim($row['supplier_name']) : null;

        // Check if explicit batch_id or medicine_id is provided
        $batchId = !empty($row['batch_id']) ? (int) $row['batch_id'] : null;
        $medicineId = !empty($row['medicine_id']) ? (int) $row['medicine_id'] : null;

        $batch = null;
        $medicine = null;

        if ($batchId) {
            $batch = MedicineBatch::with('medicine')->find($batchId);
            if ($batch) {
                $medicine = $batch->medicine;
            }
        }

        if (!$medicine && $medicineId) {
            $medicine = Medicine::find($medicineId);
        }

        if (!$medicine) {
            $medicine = Medicine::firstOrCreate(
                ['name' => $medicineName],
                [
                    'generic_name' => $genericName,
                    'category_id' => $category->id,
                    'manufacturer' => $manufacturer,
                    'unit' => $unit,
                    'reorder_level' => $reorderLevel,
                ]
            );
        } else {
            $medicine->update([
                'name' => $medicineName,
                'generic_name' => $genericName ?? $medicine->generic_name,
                'category_id' => $category->id,
                'manufacturer' => $manufacturer ?? $medicine->manufacturer,
                'unit' => $unit ?: $medicine->unit,
                'reorder_level' => $reorderLevel,
            ]);
        }

        if (!$batch) {
            $batch = MedicineBatch::where('medicine_id', $medicine->id)
                ->where('batch_no', $batchNo)
                ->first();
        }

        if ($batch) {
            // Updating existing batch
            $oldQuantity = $batch->quantity_in_stock;
            $diff = $newQuantity - $oldQuantity;

            $batch->update([
                'batch_no' => $batchNo,
                'expiry_date' => $expiryDate,
                'purchase_price' => $purchasePrice,
                'mrp' => $mrp,
                'quantity_in_stock' => $newQuantity,
                'supplier_name' => $supplierName ?? $batch->supplier_name,
            ]);

            if ($diff !== 0) {
                StockLedger::create([
                    'medicine_id' => $medicine->id,
                    'medicine_batch_id' => $batch->id,
                    'type' => $diff > 0 ? 'in' : 'out',
                    'quantity' => abs($diff),
                    'reference_type' => 'excel_import_update',
                    'reference_id' => null,
                    'notes' => 'Stock updated via Excel edit',
                    'created_by' => Auth::id(),
                ]);
            }

            $this->updatedCount++;
        } else {
            // Creating new batch
            $batch = MedicineBatch::create([
                'medicine_id' => $medicine->id,
                'batch_no' => $batchNo,
                'expiry_date' => $expiryDate,
                'purchase_price' => $purchasePrice,
                'mrp' => $mrp,
                'quantity_in_stock' => $newQuantity,
                'supplier_name' => $supplierName,
                'purchased_at' => now(),
            ]);

            StockLedger::create([
                'medicine_id' => $medicine->id,
                'medicine_batch_id' => $batch->id,
                'type' => 'in',
                'quantity' => $newQuantity,
                'reference_type' => 'excel_import',
                'reference_id' => null,
                'notes' => 'Bulk Excel Import',
                'created_by' => Auth::id(),
            ]);

            $this->createdCount++;
        }

        return $medicine;
    }

    public function rules(): array
    {
        return [
            'medicine_name' => ['required', 'string'],
            'batch_no' => ['required'],
            'expiry_date' => ['required'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'mrp' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function transformDate($value): ?string
    {
        if (empty($value)) {
            return now()->addYear()->format('Y-m-d');
        }

        if (is_numeric($value)) {
            try {
                return ExcelDate::excelToDateTimeObject($value)->format('Y-m-d');
            } catch (\Throwable $e) {
                // Ignore fallback
            }
        }

        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return now()->addYear()->format('Y-m-d');
        }
    }

    public function getCreatedCount(): int
    {
        return $this->createdCount;
    }

    public function getUpdatedCount(): int
    {
        return $this->updatedCount;
    }
}
