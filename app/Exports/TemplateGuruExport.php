<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateGuruExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'nip_nuptk', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 
            'tanggal_lahir', 'no_hp', 'pendidikan_terakhir', 'alamat'
        ];
    }

    public function array(): array
    {
        return [
            ['198001012005011001', 'Budi Santoso, S.Pd.', 'L', 'Bandung', '1980-01-01', '081234567890', 'S1 Pendidikan Matematika', 'Jl. Raya Cicalengka No. 123'],
            ['', 'Siti Aminah, S.Ag.', 'P', 'Garut', '1985-05-15', '081987654321', 'S1 PAI', 'Jl. Cicalengka Indah No. 45'],
        ];
    }
}