<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LoansExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $loans;
    protected $rowNumber = 1;
    
    public function __construct($loans)
    {
        $this->loans = $loans;
    }

    public function collection()
    {
        return $this->loans;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Anggota',
            'Judul Buku',
            'Tanggal Pinjam',
            'Jatuh Tempo',
            'Tanggal Kembali',
            'Status',
            'Denda (Rp)'
        ];
    }

    public function map($loan): array
    {
        $status = 'Aktif';
        if ($loan->return_date) {
            $status = 'Dikembalikan';
        } elseif ($loan->due_date < now()) {
            $status = 'Terlambat';
        }

        return [
            $this->rowNumber++,
            $loan->member->name ?? '-',
            $loan->book->title ?? '-',
            $loan->loan_date->format('d/m/Y'),
            $loan->due_date->format('d/m/Y'),
            $loan->return_date ? $loan->return_date->format('d/m/Y') : '-',
            $status,
            $loan->fine
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
