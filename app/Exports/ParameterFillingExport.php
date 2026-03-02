<?php

namespace App\Exports;

use App\Models\ParameterFilling;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ParameterFillingExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ParameterFilling::select(
            'kode_gabung',
            'tanggal',
            'shift',
            'sku',
            'line',
            'operator',
            'check_ke'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Kode Gabung',
            'Tanggal',
            'Shift',
            'SKU',
            'Line',
            'Operator',
            'Check Ke',
        ];
    }
}



