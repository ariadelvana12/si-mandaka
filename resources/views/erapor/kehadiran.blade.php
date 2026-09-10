@extends('layouts.erapor')

@section('title', 'Data Kehadiran')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Rekap Kehadiran Siswa</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Data absensi tersinkronisasi otomatis dengan Si-Mandaka. Modul ini hanya untuk keperluan rekap dan cetak PDF (Read-Only).</p>
    </div>

    @if(!$ta_aktif)
    <div class="mb-6 px-5 py-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm font-bold flex items-center gap-3">
        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        Peringatan: Tidak ada Tahun Ajaran yang aktif. Data kehadiran tidak dapat difilter dengan baik.
    </div>
    @endif

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form action="{{ route('erapor.kehadiran') }}" method="GET" class="relative w-full sm:max-w-md flex items-center">
                <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider hidden sm:block mr-2">Akses Modul</span>
                <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-100 text-gray-600 border border-gray-200 rounded-lg text-xs font-extrabold uppercase shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    Read Only
                </div>
            </div>
        </div>

        <!-- Tabel Responsif -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Kelas</th>
                        <th class="px-6 py-4 font-bold text-center">Jumlah Siswa</th>
                        <th class="px-6 py-4 font-bold text-center">Rata-Rata Kehadiran</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi PDF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelas as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $kelas->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-sm">{{ $k->nama_kelas }}</div>
                                <div class="text-[11px] text-gray-400 font-medium mt-0.5">Total Data Absen: {{ $k->total_absen ?? 0 }} Hari</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 font-extrabold rounded-lg text-xs border border-gray-200">
                                    {{ $k->siswas_count ?? 0 }} Orang
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php 
                                    $persen = $k->persentase ?? 0;
                                    $color = $persen > 85 ? 'text-green-600 bg-green-50 border-green-200' : ($persen > 60 ? 'text-orange-600 bg-orange-50 border-orange-200' : 'text-red-600 bg-red-50 border-red-200');
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 {{ $color }} border rounded-xl text-xs font-bold shadow-sm">
                                    {{ $persen }}%
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <!-- Tombol Buka Modal PDF -->
                                <button onclick="openPdfModal({{ $k->id }}, '{{ $k->nama_kelas }}')" class="inline-flex items-center gap-2 px-4 py-2 bg-maarif-700 hover:bg-maarif-800 text-white rounded-xl text-xs font-bold transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                                    Cetak Rekap
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-gray-500 font-medium text-sm">Tidak ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kelas->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $kelas->links() }}</div> @endif
    </div>

    <!-- ============================================== -->
    <!-- 🌟 MODAL CETAK REKAP PDF 🌟 -->
    <!-- ============================================== -->
    <div id="modalPdf" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Cetak Rekap PDF</h3>
                <button onclick="document.getElementById('modalPdf').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <!-- Form mengarah ke URL dinamis via Javascript -->
            <form id="formCetakPdf" method="GET" target="_blank" class="p-6">
                <div class="mb-4">
                    <p class="text-sm font-medium text-gray-500">Pilih periode rekap absensi untuk kelas <span id="labelNamaKelas" class="font-bold text-maarif-700"></span></p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Bulan</label>
                        <select name="bulan" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-maarif-600 outline-none text-sm cursor-pointer">
                            @foreach(['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'] as $num => $name)
                                <option value="{{ $num }}" {{ date('m') == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tahun</label>
                        <select name="tahun" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-maarif-600 outline-none text-sm cursor-pointer">
                            @for($i = date('Y'); $i >= date('Y') - 3; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalPdf').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold text-sm hover:bg-gray-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" onclick="document.getElementById('modalPdf').classList.add('hidden')" class="px-5 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold text-sm rounded-xl flex items-center gap-2 shadow-sm transition-colors">
                        <!-- Ikon "Mata" (View) -->
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Lihat PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS untuk memanipulasi form action cetak PDF -->
    <script>
        function openPdfModal(kelas_id, nama_kelas) {
            document.getElementById('labelNamaKelas').innerText = nama_kelas;
            document.getElementById('formCetakPdf').action = '/e-rapor/kehadiran/pdf/' + kelas_id;
            document.getElementById('modalPdf').classList.remove('hidden');
        }
    </script>
@endsection