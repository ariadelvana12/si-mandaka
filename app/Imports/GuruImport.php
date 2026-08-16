<?php

namespace App\Imports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuruImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nama_lengkap']) || $row['nama_lengkap'] == null) {
            return null; // Skip baris kosong
        }

        // Cek apakah NIP/NUPTK sudah ada (dan bukan kosong)
        if (!empty($row['nip_nuptk'])) {
            $guru = Guru::where('nip_nuptk', $row['nip_nuptk'])->first();
            if ($guru) {
                // Update jika NIP sama
                $guru->update([
                    'nama_lengkap' => $row['nama_lengkap'],
                    'jenis_kelamin' => strtoupper($row['jenis_kelamin'] ?? 'L'),
                    'tempat_lahir' => $row['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
                    'no_hp' => $row['no_hp'] ?? null,
                    'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? null,
                    'alamat' => $row['alamat'] ?? null,
                ]);
                return null;
            }
        }

        // Create baru
        return new Guru([
            'nip_nuptk' => $row['nip_nuptk'] ?? null,
            'nama_lengkap' => $row['nama_lengkap'],
            'jenis_kelamin' => strtoupper($row['jenis_kelamin'] ?? 'L'),
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
            'no_hp' => $row['no_hp'] ?? null,
            'pendidikan_terakhir' => $row['pendidikan_terakhir'] ?? null,
            'alamat' => $row['alamat'] ?? null,
        ]);
    }
}