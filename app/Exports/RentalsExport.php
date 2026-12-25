<?php

namespace App\Exports;

use App\Models\Rental;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RentalsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Rental::with(['item', 'renter'])
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Barang',
            'Nama Penyewa',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Total Harga',
            'Status'
        ];
    }

    public function map($rental): array
    {
        return [
            $rental->id,
            $rental->item?->name ?? '-',
            $rental->renter?->name ?? '-',
            $rental->start_date,
            $rental->end_date,
            $rental->total_price,
            ucfirst($rental->status)
        ];
    }
}
