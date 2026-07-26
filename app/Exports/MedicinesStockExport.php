<?php

namespace App\Exports;

use App\Models\MedicineBatch;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MedicinesStockExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return [
            'batch_id',
            'medicine_id',
            'medicine_name',
            'generic_name',
            'category',
            'manufacturer',
            'unit',
            'batch_no',
            'expiry_date',
            'purchase_price',
            'mrp',
            'quantity',
            'reorder_level',
            'supplier_name',
        ];
    }

    public function collection()
    {
        return MedicineBatch::with(['medicine.category'])
            ->get()
            ->map(function ($batch) {
                return [
                    'batch_id' => $batch->id,
                    'medicine_id' => $batch->medicine_id,
                    'medicine_name' => $batch->medicine->name ?? '',
                    'generic_name' => $batch->medicine->generic_name ?? '',
                    'category' => $batch->medicine->category->name ?? 'General',
                    'manufacturer' => $batch->medicine->manufacturer ?? '',
                    'unit' => $batch->medicine->unit ?? 'tablet',
                    'batch_no' => $batch->batch_no,
                    'expiry_date' => $batch->expiry_date ? $batch->expiry_date->format('Y-m-d') : '',
                    'purchase_price' => $batch->purchase_price,
                    'mrp' => $batch->mrp,
                    'quantity' => $batch->quantity_in_stock,
                    'reorder_level' => $batch->medicine->reorder_level ?? 10,
                    'supplier_name' => $batch->supplier_name ?? '',
                ];
            });
    }
}
