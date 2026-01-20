<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Pengasuh;

class PengasuhExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pengasuh::select('id', 'nik', 'nama', 'ttl', 'jenis_kelamin', 'pendidikan', 'alamat', 'no_hp')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIK',
            'Nama',
            'TTL',
            'Jenis Kelamin',
            'Pendidikan',
            'Alamat',
            'No. HP'
        ];
    }
}
