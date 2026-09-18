@extends('layouts.erapor')

@section('title', 'Data Capaian Akhir')

@section('content')
<div class="mb-4 flex items-center gap-4">
    <a href="{{ route('erapor.walas.kokurikuler.kegiatan', $kelompok->id) }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Data Capaian Akhir</h1>
</div>

<!-- Alert Biru Persis Video -->
<div class="mb-6 px-4 py-3 bg-blue-50 text-blue-800 border border-blue-200 rounded-xl font-medium text-sm flex justify-between items-center">
    <span>Capaian akhir digunakan sebagai indikator penilaian kokurikuler. Disarankan mencantumkan dua capaian akhir per kegiatan.</span>
    <button class="text-blue-500 hover:text-blue-800">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>

<!-- Notifikasi -->
@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Kartu Info 4 Baris -->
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
    <div class="grid grid-cols-12 gap-3">
        <div class="col-span-3 text-sm font-bold text-gray-700">Nama Kegiatan</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kegiatan->nama_kegiatan }}</div>
    </div>
</div>

<!-- Tombol Tambah & Tabel -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <button onclick="bukaModal('modal-tambah-capaian')" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Capaian Akhir
        </button>
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Tampilkan</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1 focus:ring-blue-500 outline-none">
                <option>10</option>
            </select>
            <span class="text-sm text-gray-600 font-medium">data</span>
            <input type="text" placeholder="Cari..." class="ml-4 border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-1.5 focus:ring-blue-500 outline-none w-48">
        </div>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                <th class="px-4 py-4 font-extrabold w-12 text-center">No.</th>
                <th class="px-4 py-4 font-extrabold w-1/3">Dimensi</th>
                <th class="px-4 py-4 font-extrabold flex-1">Capaian Akhir</th>
                <th class="px-4 py-4 font-extrabold w-40 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($capaian_list as $index => $capaian)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                <td class="px-4 py-4 text-sm text-gray-800 font-bold">{{ $capaian->dimensi }}</td>
                <td class="px-4 py-4 text-sm text-gray-600 leading-snug">{{ $capaian->capaian_akhir }}</td>
                <td class="px-4 py-4 text-center">
                    <div class="flex items-center justify-center gap-1.5">
                        <!-- 🌟 TOMBOL EDIT AKTIF -->
                        <button onclick='editCapaian("{{ $capaian->id }}", @json($capaian->dimensi), @json($capaian->capaian_akhir))' class="px-3 py-1.5 bg-amber-50 text-amber-600 border border-amber-200 rounded text-xs font-bold hover:bg-amber-500 hover:text-white transition-colors">Edit</button>
                        
                        <!-- TOMBOL HAPUS -->
                        <form action="{{ route('erapor.walas.kokurikuler.capaian.hapus', $capaian->id) }}" method="POST" onsubmit="return confirm('Hapus capaian ini?');">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded text-xs font-bold hover:bg-red-600 hover:text-white transition-colors">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-500 font-medium">Data tidak ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: TAMBAH CAPAIAN AKHIR -->
<!-- ========================================== -->
<div id="modal-tambah-capaian" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform" id="content-tambah-capaian">
        <form action="{{ route('erapor.walas.kokurikuler.capaian.simpan', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $kegiatan->id]) }}" method="POST">
            @csrf
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900">Tambah Data Capaian Akhir</h3>
                <button type="button" onclick="tutupModal('modal-tambah-capaian')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Dimensi</label>
                    <select name="dimensi" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">-- Pilih --</option>
                        @foreach($dimensi_list as $dimensi)
                            <option value="{{ $dimensi->nama_dimensi ?? $dimensi->nama ?? $dimensi }}">{{ $dimensi->nama_dimensi ?? $dimensi->nama ?? $dimensi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Capaian Akhir</label>
                    <textarea name="capaian_akhir" rows="4" required placeholder="Ketik Capaian Akhir" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"></textarea>
                </div>
                
                <div class="flex items-center gap-2 mt-4 pt-2 border-t border-gray-100">
                    <input type="checkbox" name="yakin" id="yakin" required class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="yakin" class="text-sm font-semibold text-gray-700 cursor-pointer">Saya yakin sudah mengisi dengan benar</label>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition-colors">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: EDIT CAPAIAN AKHIR -->
<!-- ========================================== -->
<div id="modal-edit-capaian" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform" id="content-edit-capaian">
        <form id="form-edit-capaian" method="POST">
            @csrf
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-bold text-gray-900">Edit Data Capaian Akhir</h3>
                <button type="button" onclick="tutupModal('modal-edit-capaian')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Dimensi</label>
                    <select name="dimensi" id="edit-dimensi" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">-- Pilih --</option>
                        @foreach($dimensi_list as $dimensi)
                            <option value="{{ $dimensi->nama_dimensi ?? $dimensi->nama ?? $dimensi }}">{{ $dimensi->nama_dimensi ?? $dimensi->nama ?? $dimensi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Capaian Akhir</label>
                    <textarea name="capaian_akhir" id="edit-capaian-akhir" rows="4" required placeholder="Ketik Capaian Akhir" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none resize-none"></textarea>
                </div>
                
                <div class="flex items-center gap-2 mt-4 pt-2 border-t border-gray-100">
                    <input type="checkbox" name="yakin" id="edit-yakin" required class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="edit-yakin" class="text-sm font-semibold text-gray-700 cursor-pointer">Saya yakin sudah mengisi dengan benar</label>
                </div>
            </div>

            <div class="px-6 py-4 bg-gray-50 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
            </div>
        </form>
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

    // 🌟 FUNGSI BARU UNTUK MENGISI MODAL EDIT
    function editCapaian(id, dimensi, capaian_akhir) {
        // Ganti URL form action sesuai ID capaian
        document.getElementById('form-edit-capaian').action = '/e-rapor/walas/kokurikuler/capaian/' + id + '/update';
        
        // Isi nilai ke input
        document.getElementById('edit-dimensi').value = dimensi;
        document.getElementById('edit-capaian-akhir').value = capaian_akhir;
        
        // Buka Modal Edit
        bukaModal('modal-edit-capaian');
    }
</script>
@endsection