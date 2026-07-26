<?php

namespace App\Imports;

use App\Models\Medicine;
use App\Models\MedicineBatch;
use App\Models\MedicineCategory;
use App\Models\StockLedger;
use Illuminate\Support\Facades::Auth;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MedicinesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    public function model(array $row)
    {
        $categoryName = trim($row['category'] ?? 'General');
        $category = MedicineCategory::firstOrCreate(['name' => $categoryName]);

        $medicine = Medicine::firstOrCreate(
            ['name' => trim($row['medicine_name'])],
            [
                'generic_name' => $row['generic_name'] ?? null,
                'category_id' => $category->id,
                'manufacturer' => $row['manufacturer'] ?? null,
                'unit' => strtolower($row['unit'] ?? 'tablet'),
                'reorder_level' => (int) ($row['reorder_level'] ?? 10),
            ]
        );

        $batch = MedicineBatch::create([
            'medicine_id' => $medicine->id,
            'batch_no' => trim($row['batch_no']),
            'expiry_date' => $row['expiry_date'],
            'purchase_price' => (float) $row['purchase_price'],
            'mrp' => (float) $row['mrp'],
            'quantity_in_stock' => (int) $row['quantity'],
            'supplier_name' => $row['supplier_name'] ?? null,
            'purchased_at' => now(),
        ]);

        StockLedger::create([
            'medicine_id' => $medicine->id,
            'medicine_batch_id' => $batch->id,
            'type' => 'in',
            'quantity' => (int) $row['quantity'],
            'reference_type' => 'import',
            'reference_id' => null,
            'notes' => 'Bulk Excel Import',
            'created_by' => Auth::id(),
        ]);

        return $medicine;
    }

    public function rules(): array
    {
        return [
            'medicine_name' => ['required', 'string'],
            'batch_no' => ['required', 'string'],
            'expiry_date' => ['required', 'date'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'mrp' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
