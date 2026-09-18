@extends('layouts.erapor')

@section('title', 'Kelola Nilai Kokurikuler')

@section('content')
<div class="mb-4 flex items-center gap-4">
    <a href="{{ route('erapor.walas.kokurikuler.kegiatan', $kelompok->id) }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Kelola Nilai Kokurikuler</h1>
</div>

@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- KARTU HEADER -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Nama Kelompok</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->nama_kelompok }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Kelas</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->kelas }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Guru/Koordinator</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->koordinator }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3 mb-4">
        <div class="col-span-3 text-sm font-bold text-gray-700">Nama Kegiatan</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kegiatan->nama_kegiatan }}</div>
    </div>

    <!-- LIST CAPAIAN PROFIL -->
    <div class="grid grid-cols-12 gap-3">
        <div class="col-span-3 text-sm font-bold text-gray-700 pt-1">Capaian Profil</div>
        <div class="col-span-9 space-y-2">
            @forelse($capaian_list as $index => $cap)
                <div class="flex items-center justify-between bg-gray-50 border border-gray-100 px-4 py-2 rounded-lg">
                    <span class="text-sm font-semibold text-gray-800">{{ $index + 1 }}. {{ Str::limit($cap->capaian_akhir, 60) }}</span>
                    <button type="button" onclick="lihatCapaian('{{ addslashes($cap->dimensi) }}', '{{ addslashes($cap->capaian_akhir) }}')" class="p-1.5 bg-amber-100 text-amber-700 rounded hover:bg-amber-200 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                </div>
            @empty
                <span class="text-sm text-gray-500 italic">- Belum ada capaian yang diinput -</span>
            @endforelse
        </div>
    </div>
</div>

<form action="{{ route('erapor.walas.kokurikuler.nilai.simpan', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $kegiatan->id]) }}" method="POST">
    @csrf
    
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <button type="button" class="flex items-center gap-1.5 px-4 py-2 bg-yellow-400 text-yellow-900 rounded-lg text-sm font-extrabold shadow-sm hover:bg-yellow-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Deskripsi Capaian Kokurikuler
            </button>
            <div class="flex items-center gap-3">
                <button type="button" onclick="bukaModal('modal-bulk')" class="flex items-center gap-1.5 px-4 py-2 bg-emerald-500 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-emerald-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Terapkan Predikat Rata
                </button>
                <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-2 focus:ring-blue-500 outline-none w-48">
            </div>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                    <th class="px-4 py-4 font-extrabold w-12 text-center">No.</th>
                    <th class="px-4 py-4 font-extrabold w-32 text-center">NIS</th>
                    <th class="px-4 py-4 font-extrabold flex-1">Nama</th>
                    <th class="px-4 py-4 font-extrabold w-20 text-center">L/P</th>
                    <th class="px-4 py-4 font-extrabold w-48 text-center">Predikat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($anggota_list as $index => $siswa)
                    @php
                        $dbNilai = $nilai_list->firstWhere('siswa_id', $siswa->id);
                        $predikat_terpilih = $dbNilai ? $dbNilai->predikat : '';
                    @endphp
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 text-center font-semibold">{{ $siswa->nis ?? $siswa->nisn ?? '-' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 font-bold uppercase">{{ $siswa->nama_lengkap ?? $siswa->nama ?? 'Tanpa Nama' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 text-center font-bold">{{ strtoupper($siswa->jenis_kelamin ?? 'L') }}</td>
                        <td class="px-4 py-3 text-center">
                            <select name="predikat[{{ $siswa->id }}]" class="select-predikat w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none cursor-pointer">
                                <option value="">-- Pilih --</option>
                                <option value="Sangat Baik" {{ $predikat_terpilih == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                                <option value="Baik" {{ $predikat_terpilih == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Cukup" {{ $predikat_terpilih == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                                <option value="Kurang" {{ $predikat_terpilih == 'Kurang' ? 'selected' : '' }}>Kurang</option>
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4 bg-gray-50 flex items-center justify-between border-t border-gray-100">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="yakin" id="yakin" required class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="yakin" class="text-sm font-semibold text-gray-700 cursor-pointer">Saya yakin sudah mengisi dengan benar</label>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
        </div>
    </div>
</form>

<!-- ========================================== -->
<!-- 🌟 MODAL: LIHAT DETAIL CAPAIAN PROFIL -->
<!-- ========================================== -->
<div id="modal-detail-capaian" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform" id="content-detail-capaian">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Detail Capaian Profil</h3>
            <button type="button" onclick="tutupModal('modal-detail-capaian')" class="text-gray-400 hover:text-red-500 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-12 gap-4 border-b border-gray-100 pb-4">
                <div class="col-span-3 text-sm font-bold text-gray-500">Dimensi</div>
                <div class="col-span-9 text-sm font-bold text-gray-900">: <span id="view-dimensi"></span></div>
            </div>
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-3 text-sm font-bold text-gray-500">Capaian Akhir</div>
                <div class="col-span-9 text-sm text-gray-800 leading-relaxed">: <span id="view-capaian"></span></div>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: TERAPKAN PREDIKAT RATA (BULK) -->
<!-- ========================================== -->
<div id="modal-bulk" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform" id="content-bulk">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-emerald-50">
            <h3 class="text-base font-bold text-emerald-800">Terapkan Predikat Rata</h3>
            <button type="button" onclick="tutupModal('modal-bulk')" class="text-emerald-500 hover:text-emerald-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 text-center">
            <select id="bulk-predikat" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm font-bold text-gray-700 focus:ring-emerald-500 focus:border-emerald-500 outline-none text-center cursor-pointer mb-4">
                <option value="">-- Pilih Predikat --</option>
                <option value="Sangat Baik">Sangat Baik</option>
                <option value="Baik">Baik</option>
                <option value="Cukup">Cukup</option>
                <option value="Kurang">Kurang</option>
            </select>
            <button type="button" onclick="terapkanKeSemua()" class="w-full px-6 py-2.5 bg-emerald-500 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-emerald-600 transition-colors">Terapkan</button>
        </div>
    </div>
</div>

<script>
    function bukaModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.classList.remove('hidden');
        setTimeout(() => { modal.firstElementChild.classList.remove('scale-95'); }, 10);
    }

    function tutupModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.firstElementChild.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }

    function lihatCapaian(dimensi, capaian) {
        document.getElementById('view-dimensi').innerText = dimensi;
        document.getElementById('view-capaian').innerText = capaian;
        bukaModal('modal-detail-capaian');
    }

    function terapkanKeSemua() {
        const value = document.getElementById('bulk-predikat').value;
        if (!value) {
            alert('Pilih predikat terlebih dahulu!');
            return;
        }
        
        // Ubah semua dropdown yang ada class 'select-predikat'
        const selects = document.querySelectorAll('.select-predikat');
        selects.forEach(select => {
            select.value = value;
        });

        tutupModal('modal-bulk');
        
        // Notifikasi Native Simple (Opsional)
        alert('Berhasil menerapkan predikat "' + value + '" ke semua siswa! Jangan lupa klik Simpan Perubahan.');
    }
</script>
@endsection