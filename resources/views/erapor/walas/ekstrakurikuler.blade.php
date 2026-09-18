@extends('layouts.erapor')

@section('title', 'Kelola Ekstrakurikuler Kelas')

@section('content')
<div class="mb-6 flex items-center gap-4">
    <div class="p-2 bg-blue-50 rounded-lg text-blue-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path></svg>
    </div>
    <h1 class="text-2xl font-bold text-gray-900">Kelola Ekstrakurikuler Kelas</h1>
</div>

@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Kartu Info Kelas Standar Si-Mandaka -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6 flex flex-col gap-2 relative overflow-hidden">
    <button class="absolute top-4 right-4 flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-600 border border-blue-200 rounded-full text-xs font-extrabold hover:bg-blue-100 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
        Data Perwalian
    </button>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Wali Kelas</div>
        <div class="col-span-9 text-sm font-extrabold text-gray-900">: {{ $user->nama_lengkap ?? $user->name }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Kelas Perwalian</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $kelas_walas->nama_kelas }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Jumlah Siswa</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ count($anggota_list) }} Siswa</div>
    </div>
</div>

<!-- Tabel Utama Standar UI -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <!-- Header Tabel -->
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Tampilkan</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-blue-500 outline-none">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
            <span class="text-sm text-gray-600 font-medium">data</span>
        </div>
        <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-1.5 focus:ring-blue-500 outline-none w-64">
    </div>

    <!-- Isi Tabel -->
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                <th class="px-4 py-4 font-extrabold w-16 text-center">No.</th>
                <th class="px-4 py-4 font-extrabold w-32">NIS</th>
                <th class="px-4 py-4 font-extrabold w-64">Nama Siswa</th>
                <th class="px-4 py-4 font-extrabold flex-1">Ekstrakurikuler Terpilih</th>
                <th class="px-4 py-4 font-extrabold w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($anggota_list as $index => $siswa)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                <td class="px-4 py-4 text-sm text-gray-600 font-semibold">{{ $siswa->nis ?? $siswa->nisn ?? '-' }}</td>
                <td class="px-4 py-4 text-sm text-gray-900 font-bold uppercase">{{ $siswa->nama_lengkap ?? $siswa->nama }}</td>
                <td class="px-4 py-4 text-sm">
                    @if($siswa->nama_ekskul_list == '-')
                        <span class="px-2.5 py-1 bg-red-50 text-red-600 rounded text-xs font-bold">Belum Ikut Ekskul</span>
                    @else
                        <span class="font-semibold text-blue-700">{{ $siswa->nama_ekskul_list }}</span>
                    @endif
                </td>
                <td class="px-4 py-4 text-center">
                    <button onclick='bukaModalMapping({{ $siswa->id }}, "{{ addslashes($siswa->nama_lengkap ?? $siswa->nama) }}", @json($siswa->ekskul_ids))' class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-extrabold hover:bg-blue-700 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                        Mapping
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-10 text-center text-gray-500 font-medium">Belum ada data siswa di kelas ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer Tabel (Pagination) -->
    <div class="p-4 border-t border-gray-100 bg-gray-50/50 flex justify-between items-center">
        <span class="text-sm text-gray-500 font-medium">Menampilkan 1 - {{ count($anggota_list) }} dari {{ count($anggota_list) }} data</span>
        <div class="flex items-center gap-1">
            <button class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-sm text-gray-400 cursor-not-allowed">&laquo;</button>
            <button class="px-3 py-1.5 bg-blue-600 text-white border border-blue-600 rounded-lg text-sm font-bold">1</button>
            <button class="px-3 py-1.5 bg-white border border-gray-200 rounded-lg text-sm text-gray-400 cursor-not-allowed">&raquo;</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL: MAPPING EKSKUL -->
<!-- ========================================== -->
<div id="modal-mapping" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col transform scale-95 transition-transform" id="content-mapping">
        <form action="{{ route('erapor.walas.ekskul.mapping') }}" method="POST">
            @csrf
            <input type="hidden" name="siswa_id" id="form-siswa-id">
            
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Mapping Ekstrakurikuler</h3>
                    <p class="text-xs font-medium text-gray-500 mt-0.5">Siswa: <span id="modal-nama-siswa" class="font-bold text-blue-600"></span></p>
                </div>
                <button type="button" onclick="tutupModal('modal-mapping')" class="text-gray-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 bg-slate-50 max-h-[60vh] overflow-y-auto space-y-3">
                <p class="text-sm font-bold text-gray-700 mb-2">Pilih ekstrakurikuler yang diikuti:</p>
                
                @forelse($semua_ekskul as $master)
                <label class="flex items-center gap-4 p-4 bg-white border border-gray-200 rounded-xl cursor-pointer hover:border-blue-300 hover:bg-blue-50/30 transition-all">
                    <input type="checkbox" name="ekskul_ids[]" value="{{ $master->id }}" id="ekskul-{{ $master->id }}" class="checkbox-ekskul w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 transition-colors">
                    <div class="flex-1">
                        <h4 class="text-sm font-bold text-gray-900">{{ $master->nama_ekskul }}</h4>
                      <p class="text-xs text-gray-500 mt-0.5">
    Pembina: {{ is_object($master->pembina) ? ($master->pembina->nama_lengkap ?? $master->pembina->name) : ($master->pembina ?? $master->nama_pembina ?? 'Belum ditentukan') }}
</p>
                    </div>
                </label>
                @empty
                <div class="text-center py-6 text-sm text-gray-500">
                    Master Ekstrakurikuler belum dibuat oleh Admin.
                </div>
                @endforelse
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-white flex justify-end shrink-0">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">Simpan Mapping</button>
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

    function bukaModalMapping(siswa_id, nama_siswa, ekskul_ids) {
        document.getElementById('form-siswa-id').value = siswa_id;
        document.getElementById('modal-nama-siswa').innerText = nama_siswa;

        document.querySelectorAll('.checkbox-ekskul').forEach(cb => { cb.checked = false; });
        ekskul_ids.forEach(id => {
            const cb = document.getElementById('ekskul-' + id);
            if (cb) cb.checked = true;
        });

        bukaModal('modal-mapping');
    }
</script>
@endsection