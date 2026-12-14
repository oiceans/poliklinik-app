<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PasienExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    private int $rowNumber = 0;

    public function collection(): Enumerable
    {
        return User::where('role', 'pasien')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'No. RM',
            'Nama Pasien',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
        ];
    }

    public function map($pasien): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $pasien->no_rm ?? '-',
            $pasien->nama,
            $pasien->email,
            $pasien->no_ktp ? ' ' . $pasien->no_ktp : '-',
            $pasien->no_hp ? ' ' . $pasien->no_hp : '-',
            $pasien->alamat ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}