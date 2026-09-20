@extends('layouts.erapor')
@section('title', 'Detail Cetak Rapor')

@section('content')
    <div class="mb-6">
        <!-- DIUBAH: Mengarah ke walasCetakRaporIndex -->
        <a href="{{ route('erapor.walas.cetakrapor') }}" class="inline-flex items-center gap-1 text-sm font-bold text-gray-500 hover:text-maarif-700 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali ke Daftar Kelas
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Cetak Rapor Kelas {{ $kelas->nama_kelas }}</h1>
    </div>

    <!-- Panel Pengaturan Cetak -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm mb-8 overflow-hidden">
        <div class="p-6 bg-gray-50/30">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                <!-- Info Kelas -->
                <div class="space-y-3">
                    <div class="flex items-center gap-4 text-sm">
                        <span class="font-bold text-gray-500 w-32 uppercase tracking-wider text-[11px]">Nama Kelas</span> 
                        <span class="font-bold text-gray-900">: {{ $kelas->nama_kelas }}</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="font-bold text-gray-500 w-32 uppercase tracking-wider text-[11px]">Wali Kelas</span> 
                        <span class="font-bold text-gray-900">: {{ $kelas->walikelas->nama_lengkap ?? $kelas->walikelas->name ?? $kelas->walikelas->nama_guru ?? '-' }}</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm">
                        <span class="font-bold text-gray-500 w-32 uppercase tracking-wider text-[11px]">Tahun Pelajaran</span> 
                        <span class="font-bold text-gray-900">: {{ $ta_aktif->nama_tahun ?? '-' }} / {{ $ta_aktif->semester ?? '-' }}</span>
                    </div>
                </div>
                
                <!-- Pengaturan Kertas -->
                <div class="flex flex-col justify-center bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                    <label for="jenisKertas" class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-2">Pilih Jenis Kertas Cetak</label>
                    <select id="jenisKertas" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 focus:ring-2 focus:ring-maarif-600 outline-none cursor-pointer transition-colors">
                        <option value="F4">Kertas F4 (Folio)</option>
                        <option value="A4">Kertas A4</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Siswa -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden text-sm">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-[11px] uppercase tracking-wider border-b border-gray-100">
                        <th class="px-6 py-4 font-bold border-r border-gray-100 w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold border-r border-gray-100">NIS/NISN</th>
                        <th class="px-6 py-4 font-bold border-r border-gray-100">Nama Lengkap</th>
                        <th class="px-4 py-4 font-bold border-r border-gray-100 text-center">L/P</th>
                        <th class="px-6 py-4 font-bold text-center">Tindakan Cetak PDF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $index =>$s)
                        <tr class="hover:bg-blue-50/30 transition-colors bg-white">
                            <td class="px-6 py-4 border-r border-gray-100 text-gray-500 font-medium text-center">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 border-r border-gray-100 font-mono text-gray-600 text-xs">{{ $s->nis ?? $s->nisn ?? '-' }}</td>
                            <td class="px-6 py-4 border-r border-gray-100 font-bold text-gray-900">{{ strtoupper($s->nama_lengkap ?? $s->nama) }}</td>
                            <td class="px-4 py-4 border-r border-gray-100 font-bold text-gray-500 text-center">{{ strtoupper(substr($s->jenis_kelamin ?? $s->jk ?? '-', 0, 1)) }}</td>
                            
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-3">
                                    <!-- Tombol Kelengkapan Rapor (Orange) -->
                                    <button onclick="cetakPdf('kelengkapan', {{ $s->id }})" class="inline-flex items-center gap-2 px-4 py-2 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white border border-amber-200 hover:border-amber-500 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        Kelengkapan Rapor
                                    </button>
                                    
                                    <!-- Tombol Rapor Semester (Teal/Biru) -->
                                    <button onclick="cetakPdf('semester', {{ $s->id }})" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-blue-600 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                        Rapor Semester
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500 text-sm font-medium">Belum ada data siswa di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Script Navigasi Cetak PDF -->
    <script>
        function cetakPdf(jenisRapor, siswaId) {
            const jenisKertas = document.getElementById('jenisKertas').value;
            // DIUBAH: Rute diarahkan ke controller walas yang akan kita buat
            const url = `/e-rapor/walas/cetak-rapor/${jenisRapor}/${siswaId}?kertas=${jenisKertas}`;
            window.open(url, '_blank');
        }
    </script>
@endsection