<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MedicinesSampleExport implements FromArray, WithHeadings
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

    public function array(): array
    {
        return [
            [
                '', // batch_id (leave empty for new batch)
                '', // medicine_id (leave empty for new medicine)
                'Paracetamol 500mg',
                'Acetaminophen',
                'Analgesics',
                'PharmaCorp Ltd',
                'tablet',
                'BATCH-2026-A1',
                '2027-12-31',
                '1.50',
                '3.00',
                '500',
                '50',
                'Apex Medical Supplies',
            ],
            [
                '',
                '',
                'Amoxicillin 250mg',
                'Amoxicillin Trihydrate',
                'Antibiotics',
                'BioCare Labs',
                'capsule',
                'BATCH-2026-B2',
                '2028-06-30',
                '4.00',
                '8.50',
                '250',
                '30',
                'Global Health Wholesalers',
            ],
        ];
    }
}
