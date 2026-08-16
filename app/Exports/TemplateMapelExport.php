<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateMapelExport implements FromArray, WithHeadings
{
    // Mengatur judul kolom (Baris Pertama)
    public function headings(): array
    {
        return [
            'kode_mapel',
            'nama_mapel',
        ];
    }

    // Mengisi contoh data dummy (Baris Kedua dst)
    public function array(): array
    {
        return [
            ['MP-001', 'Pendidikan Agama Islam'],
            ['MP-002', 'Bahasa Indonesia'],
            // Kamu bisa sisakan baris kosong kalau mau
        ];
    }
}