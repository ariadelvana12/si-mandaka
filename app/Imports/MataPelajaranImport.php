<?php

namespace App\Imports;

use App\Models\MataPelajaran;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MataPelajaranImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Mengecek apakah kode mapel sudah ada di database biar nggak dobel (error)
        $mapel = MataPelajaran::where('kode_mapel', $row['kode_mapel'])->first();

        if ($mapel) {
            // Kalau sudah ada, kita update saja namanya
            $mapel->update([
                'nama_mapel' => $row['nama_mapel']
            ]);
            return null; 
        }

        // Kalau belum ada, bikin data baru
        return new MataPelajaran([
            'kode_mapel' => $row['kode_mapel'],
            'nama_mapel' => $row['nama_mapel'],
        ]);
    }
}