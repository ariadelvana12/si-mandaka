@extends('layouts.erapor')

@section('title', 'Data Kehadiran')

@section('content')
    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Kehadiran</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Pantau persentase kehadiran, input absen harian, dan cetak laporan.</p>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <!-- Toolbar (Search) -->
        <div class="p-4 sm:px-6 border-b border-gray-100 flex justify-end items-center bg-white">
            <form action="{{ route('erapor.walas.ketidakhadiran') }}" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <!-- Area Tabel -->
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Nama Kelas</th>
                        <th class="py-4 px-4 sm:px-6 font-bold text-center">Total Siswa</th>
                        <th class="py-4 px-4 sm:px-6 font-bold text-center">Persentase Hadir</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-48 text-center">Aksi & Rekap</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($dataKelas as $index => $kelas)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-4 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $dataKelas->firstItem() + $index }}</td>
                            <td class="py-4 px-4 sm:px-6 font-bold text-gray-900">{{ $kelas->nama_kelas }}</td>
                            <td class="py-4 px-4 sm:px-6 text-center">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-semibold border border-gray-200">{{ $kelas->siswas_count }} Siswa</span>
                            </td>
                            <td class="py-4 px-4 sm:px-6 text-center">
                                <!-- Progress Bar Canggih -->
                                <div class="flex items-center justify-center gap-3">
                                    <div class="w-24 bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                        <div class="h-2.5 rounded-full {{ $kelas->persentase >= 80 ? 'bg-green-500' : ($kelas->persentase >= 60 ? 'bg-amber-400' : 'bg-red-500') }}" style="width: {{ $kelas->persentase }}%"></div>
                                    </div>
                                    <span class="font-bold {{ $kelas->persentase >= 80 ? 'text-green-600' : ($kelas->persentase >= 60 ? 'text-amber-500' : 'text-red-500') }}">{{ $kelas->persentase }}%</span>
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1">Dari {{ $kelas->total_absen }} rekaman data</p>
                            </td>
                            <td class="py-4 px-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Input Kehadiran -->
                                    <a href="{{ route('erapor.walas.ketidakhadiran.input', $kelas->id) }}" class="flex items-center gap-1.5 p-2 sm:px-3 sm:py-1.5 text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg sm:rounded-md transition font-bold text-[13px]" title="Input Kehadiran Harian">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375c0 .621-.504 1.125-1.125 1.125H6.375c-.621 0-1.125-.504-1.125-1.125V9.375c0-.621.504-1.125 1.125-1.125Z" /></svg>
                                        <span class="hidden sm:inline">Input / Edit Absen</span>
                                    </a>
                                    
                                    <!-- Tombol Rekap (Export PDF) -->
                                    <button onclick="openModal('modal-cetak-{{ $kelas->id }}')" class="flex items-center gap-1.5 p-2 sm:px-3 sm:py-1.5 text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded-lg sm:rounded-md transition font-bold text-[13px]" title="Cetak Rekap PDF">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.92-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0v2.796c0 1.18.91 2.164 2.09 2.201a51.964 51.964 0 0 0 6.32 0c1.18-.037 2.09-1.022 2.09-2.201V8.706Z" /></svg>
                                        <span class="hidden sm:inline">Rekap PDF</span>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== MODAL PILIH BULAN CETAK PDF ==================== -->
                        <div id="modal-cetak-{{ $kelas->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-cetak-{{ $kelas->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                                        <h3 class="text-lg font-extrabold text-gray-900">Cetak Rekap Bulanan</h3>
                                        <p class="text-[13px] text-gray-500 mt-0.5">Tentukan periode bulan untuk Kelas {{ $kelas->nama_kelas }}</p>
                                    </div>

                                    <form action="{{ route('erapor.walas.ketidakhadiran.pdf', $kelas->id) }}" method="GET" target="_blank" class="flex flex-col">
                                        <div class="px-4 py-5 sm:p-6 bg-gray-50/50">
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-1">Pilih Bulan</label>
                                                    <select name="bulan" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700 focus:border-rose-600 focus:ring-2 focus:ring-rose-100 outline-none transition cursor-pointer shadow-sm">
                                                        <option value="01" {{ date('m') == '01' ? 'selected' : '' }}>Januari</option>
                                                        <option value="02" {{ date('m') == '02' ? 'selected' : '' }}>Februari</option>
                                                        <option value="03" {{ date('m') == '03' ? 'selected' : '' }}>Maret</option>
                                                        <option value="04" {{ date('m') == '04' ? 'selected' : '' }}>April</option>
                                                        <option value="05" {{ date('m') == '05' ? 'selected' : '' }}>Mei</option>
                                                        <option value="06" {{ date('m') == '06' ? 'selected' : '' }}>Juni</option>
                                                        <option value="07" {{ date('m') == '07' ? 'selected' : '' }}>Juli</option>
                                                        <option value="08" {{ date('m') == '08' ? 'selected' : '' }}>Agustus</option>
                                                        <option value="09" {{ date('m') == '09' ? 'selected' : '' }}>September</option>
                                                        <option value="10" {{ date('m') == '10' ? 'selected' : '' }}>Oktober</option>
                                                        <option value="11" {{ date('m') == '11' ? 'selected' : '' }}>November</option>
                                                        <option value="12" {{ date('m') == '12' ? 'selected' : '' }}>Desember</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-bold text-gray-700 mb-1">Pilih Tahun</label>
                                                    <input type="number" name="tahun" value="{{ date('Y') }}" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm font-bold text-gray-700 focus:border-rose-600 focus:ring-2 focus:ring-rose-100 outline-none transition shadow-sm">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100">
                                            <button type="submit" onclick="closeModal('modal-cetak-{{ $kelas->id }}')" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-rose-600 text-base font-bold text-white hover:bg-rose-700 transition sm:w-auto sm:text-sm">Generate PDF</button>
                                            <button type="button" onclick="closeModal('modal-cetak-{{ $kelas->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-gray-500 font-medium">Belum ada kelas yang terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($dataKelas->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
                {{ $dataKelas->links() }}
            </div>
        @endif
    </div>

    <!-- SCRIPT UNTUK MEMBUKA MODAL -->
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
        }
        function closeModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.add('opacity-0'); content.classList.remove('scale-100'); content.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }
    </script>
@endsection