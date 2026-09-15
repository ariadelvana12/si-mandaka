<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LegerExport implements FromView, ShouldAutoSize
{
    protected $kelas;
    protected $siswas;
    protected $mapels;

    public function __construct($kelas, $siswas, $mapels)
    {
        $this->kelas = $kelas;
        $this->siswas = $siswas;
        $this->mapels = $mapels;
    }

    public function view(): View
    {
        // Kita akan menggunakan view khusus untuk output Excel
        return view('erapor.leger_excel', [
            'kelas' => $this->kelas,
            'siswas' => $this->siswas,
            'mapels' => $this->mapels
        ]);
    }
}