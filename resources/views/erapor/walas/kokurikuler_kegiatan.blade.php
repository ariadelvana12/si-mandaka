@extends('layouts.erapor')

@section('title', 'Kegiatan Pilihan Kelompok')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('erapor.walas.kokurikuler') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-maarif-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Kegiatan Pilihan Kelompok</h1>
</div>

<!-- Notifikasi -->
@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Kartu Info Kelompok -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6 flex flex-col gap-2 relative overflow-hidden">
    <button class="absolute top-4 right-4 flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-600 border border-amber-200 rounded-full text-xs font-extrabold hover:bg-amber-100 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        Kegiatan Pilihan
    </button>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Nama Kelompok</div>
        <div class="col-span-9 text-sm font-extrabold text-gray-900">: {{ $kelompok->nama_kelompok }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Kelas</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $kelompok->kelas }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Koordinator</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $kelompok->koordinator }}</div>
    </div>
</div>

<!-- Tabel Utama -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <!-- TOMBOL TRIGGER MODAL TAMBAH -->
        <button onclick="bukaModal('modal-tambah-kegiatan')" class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Kegiatan
        </button>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                <th class="px-4 py-4 font-extrabold w-12 text-center">No.</th>
                <th class="px-4 py-4 font-extrabold w-40">Tema</th>
                <th class="px-4 py-4 font-extrabold w-56">Nama Kegiatan</th>
                <th class="px-4 py-4 font-extrabold flex-1">Deskripsi</th>
                <th class="px-4 py-4 font-extrabold w-80 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($kegiatan_list as $index => $keg)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                <td class="px-4 py-4 text-sm text-gray-800 font-bold">{{ $keg->tema }}</td>
                <td class="px-4 py-4 text-sm text-gray-800 font-semibold">{{ $keg->nama_kegiatan }}</td>
                <td class="px-4 py-4 text-sm text-gray-600 leading-snug">{{ $keg->deskripsi }}</td>
                
                <!-- 🌟 TOMBOL AKSI LENGKAP -->
                <td class="px-4 py-4">
                    <div class="flex flex-wrap items-center justify-center gap-1.5">
                        <!-- 🌟 TOMBOL CAPAIAN AKHIR (SUDAH AKTIF!) -->
                        <a href="{{ route('erapor.walas.kokurikuler.capaian', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $keg->id]) }}" class="px-2.5 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded text-xs font-bold hover:bg-blue-600 hover:text-white transition-colors">Capaian Akhir</a>
                        
                        <!-- Tombol-tombol ini DITUNDA untuk tahap berikutnya -->
                        <!-- 🌟 TOMBOL INPUT NILAI (SUDAH AKTIF!) -->
<a href="{{ route('erapor.walas.kokurikuler.nilai', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $keg->id]) }}" class="px-2.5 py-1.5 bg-amber-50 text-amber-700 border border-amber-200 rounded text-xs font-bold hover:bg-amber-500 hover:text-white transition-colors">Input Nilai</a>
                        <!-- 🌟 TOMBOL DESKRIPSI (SUDAH AKTIF!) -->
<a href="{{ route('erapor.walas.kokurikuler.deskripsi', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $keg->id]) }}" class="px-2.5 py-1.5 bg-maarif-50 text-maarif-700 border border-maarif-200 rounded text-xs font-bold hover:bg-maarif-600 hover:text-white transition-colors">Deskripsi</a>
                        <!-- 🌟 TOMBOL DETAIL (SUDAH ANTI-BUG) -->
                        <button onclick='bukaModalDetail(@json($keg->tema), @json($keg->nama_kegiatan), @json($keg->deskripsi))' class="px-2.5 py-1.5 bg-gray-50 text-gray-700 border border-gray-300 rounded text-xs font-bold hover:bg-gray-600 hover:text-white transition-colors">Detail</button>
                        
                        <!-- 🌟 TOMBOL HAPUS -->
                        <form action="{{ route('erapor.walas.kokurikuler.kegiatan.hapus', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $keg->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini dari kelas?');" class="inline-block">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded text-xs font-bold hover:bg-red-600 hover:text-white transition-colors">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center flex flex-col items-center justify-center">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3 border border-gray-100">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <span class="text-gray-500 font-medium text-sm">Belum ada kegiatan yang dipilih.</span>
                    <span class="text-gray-400 text-xs mt-1">Silakan klik tombol Tambah Kegiatan.</span>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: TAMBAH/PILIH KEGIATAN -->
<!-- ========================================== -->
<div id="modal-tambah-kegiatan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] transform scale-95 transition-transform" id="content-tambah-kegiatan">
        <form action="{{ route('erapor.walas.kokurikuler.kegiatan.simpan', $kelompok->id) }}" method="POST" class="flex flex-col h-full overflow-hidden">
            @csrf
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pilih Kegiatan Master (Admin)</h3>
                    <p class="text-xs font-medium text-gray-500 mt-0.5">Pilih kegiatan P5 yang akan dilaksanakan oleh kelas ini.</p>
                </div>
                <button type="button" onclick="tutupModal('modal-tambah-kegiatan')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-6 bg-slate-50">
                <div class="space-y-3">
                    @forelse($semua_kegiatan as $master)
                    <label class="flex items-start gap-4 p-4 bg-white border {{ in_array($master->id, $kegiatan_terpilih_ids) ? 'border-blue-400 ring-1 ring-blue-400' : 'border-gray-200' }} rounded-xl cursor-pointer hover:border-blue-300 transition-all">
                        <div class="pt-0.5">
                            <input type="checkbox" name="kegiatan_ids[]" value="{{ $master->id }}" 
                                   {{ in_array($master->id, $kegiatan_terpilih_ids) ? 'checked' : '' }}
                                   class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 transition-colors">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-extrabold px-2.5 py-1 bg-gray-100 text-gray-600 rounded uppercase tracking-wide">{{ $master->tema }}</span>
                            </div>
                            <h4 class="text-sm font-bold text-gray-900">{{ $master->nama_kegiatan }}</h4>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $master->deskripsi }}</p>
                        </div>
                    </label>
                    @empty
                    <div class="text-center py-6 text-sm text-gray-500">
                        Belum ada Master Data Kegiatan dari Admin.
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-white flex justify-end shrink-0">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">Simpan Kegiatan Terpilih</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: DETAIL KEGIATAN -->
<!-- ========================================== -->
<div id="modal-detail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform" id="content-detail">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-lg font-bold text-gray-900">Detail Kegiatan</h3>
            <button type="button" onclick="tutupModal('modal-detail')" class="text-gray-400 hover:text-red-500 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div>
                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tema</span>
                <p class="text-sm font-bold text-gray-900 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100" id="detail-tema">-</p>
            </div>
            <div>
                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Kegiatan</span>
                <p class="text-sm font-bold text-gray-900 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100" id="detail-nama">-</p>
            </div>
            <div>
                <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Kegiatan</span>
                <p class="text-sm text-gray-700 bg-gray-50 px-3 py-2 rounded-lg border border-gray-100 leading-relaxed" id="detail-deskripsi">-</p>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button onclick="tutupModal('modal-detail')" class="px-6 py-2.5 bg-gray-600 text-white rounded-lg text-sm font-bold hover:bg-gray-700 transition-colors">Tutup</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 JAVASCRIPT GLOBAL UNTUK SEMUA MODAL -->
<!-- ========================================== -->
<script>
    // Buka Modal (Anti Bug)
    function bukaModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.classList.remove('hidden');
        // Ambil elemen anak pertama (kotak putih modal)
        setTimeout(() => { modal.firstElementChild.classList.remove('scale-95'); }, 10);
    }

    // Tutup Modal (Anti Bug)
    function tutupModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.firstElementChild.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }

    // Modal Detail Khusus
    function bukaModalDetail(tema, nama, deskripsi) {
        document.getElementById('detail-tema').innerText = tema || '-';
        document.getElementById('detail-nama').innerText = nama || '-';
        document.getElementById('detail-deskripsi').innerText = deskripsi || '-';
        bukaModal('modal-detail');
    }
</script>
@endsection