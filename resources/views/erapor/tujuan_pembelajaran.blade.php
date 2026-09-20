@extends('layouts.erapor')

@section('title', 'Tujuan Pembelajaran')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Tujuan Pembelajaran</h1>
    <p class="text-sm text-gray-500 mt-1">Kelola capaian dan tujuan pembelajaran siswa berdasarkan mata pelajaran.</p>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-medium text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Results :</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
        </div>
        <div class="relative">
            <input type="text" placeholder="Search..." class="border border-gray-200 rounded-lg text-sm pl-9 pr-4 py-1.5 focus:ring-emerald-500 focus:border-emerald-500 outline-none w-64">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                    <th class="px-6 py-4 font-bold w-16 text-center">#</th>
                    <th class="px-6 py-4 font-bold flex-1 cursor-pointer hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-2">Mata Pelajaran <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-6 py-4 font-bold w-48 cursor-pointer hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-2">Rombel <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-6 py-4 font-bold w-48 cursor-pointer hover:bg-gray-100 transition-colors">
                        <div class="flex items-center gap-2">Guru <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-6 py-4 font-bold w-32 text-center cursor-pointer hover:bg-gray-100 transition-colors">
                        <div class="flex items-center justify-center gap-2">Tujuan <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $no = 1; @endphp
                @foreach($mapels as $mapel)
                    
                    {{-- Jika relasi kelasnya ada banyak (Collection) --}}
                    @if($mapel->kelas instanceof \Illuminate\Support\Collection || is_array($mapel->kelas))
                        @foreach($mapel->kelas as $kelas)
                            @php
                                $jumlah_tujuan = $tujuan_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas->id)->count();
                                $data_tujuan = $tujuan_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas->id)->values();
                                // 🌟 PROTEKSI KARAKTER SPESIAL (' ATAU ")
                                $safe_mapel_name = htmlspecialchars($mapel->nama_mapel ?? $mapel->nama_pelajaran ?? 'Tanpa Nama', ENT_QUOTES);
                                $safe_kelas_name = htmlspecialchars($kelas->nama_kelas, ENT_QUOTES);
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 text-center font-medium">{{ $no++ }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $mapel->nama_mapel ?? $mapel->nama_pelajaran ?? 'Tanpa Nama' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 uppercase">{{ $kelas->nama_kelas }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500 capitalize">{{ $user->nama_lengkap ?? $user->name }}</td>
                                <td class="px-6 py-4 text-center">
                                    <button type="button" 
                                        onclick='bukaModal("{{ $mapel->id }}", "{{ $kelas->id }}", "{{ $safe_mapel_name }}", "{{ $safe_kelas_name }}", @json($data_tujuan))' 
                                        class="inline-flex items-center justify-center px-4 py-1.5 bg-white border border-gray-300 rounded-full text-xs font-bold text-gray-700 hover:bg-gray-50 hover:border-emerald-400 hover:text-emerald-600 transition-all shadow-sm">
                                        {{ $jumlah_tujuan }} Tujuan
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    {{-- Jika relasi kelasnya cuma 1 (Single Object) --}}
                    @elseif($mapel->kelas)
                        @php
                            $kelas_id = $mapel->kelas->id ?? $mapel->kelas_id ?? 1;
                            $nama_kelas = $mapel->kelas->nama_kelas ?? 'Tanpa Kelas';
                            $jumlah_tujuan = $tujuan_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas_id)->count();
                            $data_tujuan = $tujuan_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas_id)->values();
                            
                            // 🌟 PROTEKSI KARAKTER SPESIAL (' ATAU ")
                            $safe_mapel_name = htmlspecialchars($mapel->nama_mapel ?? $mapel->nama_pelajaran ?? 'Tanpa Nama', ENT_QUOTES);
                            $safe_kelas_name = htmlspecialchars($nama_kelas, ENT_QUOTES);
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-500 text-center font-medium">{{ $no++ }}</td>
                            <td class="px-6 py-4 text-sm text-gray-900 font-semibold">{{ $mapel->nama_mapel ?? $mapel->nama_pelajaran ?? 'Tanpa Nama' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 uppercase">{{ $nama_kelas }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 capitalize">{{ $user->nama_lengkap ?? $user->name }}</td>
                            <td class="px-6 py-4 text-center">
                                <button type="button" 
                                    onclick='bukaModal("{{ $mapel->id }}", "{{ $kelas_id }}", "{{ $safe_mapel_name }}", "{{ $safe_kelas_name }}", @json($data_tujuan))' 
                                    class="inline-flex items-center justify-center px-4 py-1.5 bg-white border border-gray-300 rounded-full text-xs font-bold text-gray-700 hover:bg-gray-50 hover:border-emerald-400 hover:text-emerald-600 transition-all shadow-sm">
                                    {{ $jumlah_tujuan }} Tujuan
                                </button>
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="modal-tujuan" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh] transform scale-95 transition-transform" id="modal-content">
        
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Tujuan Pembelajaran</h3>
                <p class="text-xs text-gray-500 font-medium mt-0.5" id="modal-subtitle">Informatika - X PEMASARAN 1</p>
            </div>
            <button type="button" onclick="tutupModal()" class="text-gray-400 hover:text-red-500 transition-colors p-1 rounded-lg hover:bg-red-50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('erapor.simpan_tujuan') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
            @csrf
            <input type="hidden" name="mata_pelajaran_id" id="input-mapel-id">
            <input type="hidden" name="kelas_id" id="input-kelas-id">

            <div class="p-6 flex-1 overflow-y-auto bg-white custom-scrollbar space-y-4" id="container-tujuan">
                </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-between items-center">
                <div class="flex gap-2">
                    <button type="button" onclick="tambahBarisTujuan()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Add Item
                    </button>
                    <button type="button" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-bold shadow-sm hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Copy Tujuan
                    </button>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="tutupModal()" class="px-5 py-2 text-gray-600 font-bold text-sm hover:bg-gray-100 rounded-lg transition-colors">
                        Discard
                    </button>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-700 transition-colors">
                        Save
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('modal-tujuan');
    const modalContent = document.getElementById('modal-content');
    const containerTujuan = document.getElementById('container-tujuan');
    
    // Fungsi Buka Modal & Load Data
    function bukaModal(mapelId, kelasId, namaMapel, namaKelas, dataTujuan) {
        document.getElementById('input-mapel-id').value = mapelId;
        document.getElementById('input-kelas-id').value = kelasId;
        // Gunakan decode untuk mengembalikan karakter yang di-escape
        const d_mapel = Object.assign(document.createElement('textarea'), {innerHTML: namaMapel}).value;
        const d_kelas = Object.assign(document.createElement('textarea'), {innerHTML: namaKelas}).value;
        document.getElementById('modal-subtitle').innerText = d_mapel + " - " + d_kelas;
        
        containerTujuan.innerHTML = ''; // Bersihkan kontainer

        if(dataTujuan && dataTujuan.length > 0) {
            // Jika sudah ada data, render datanya
            dataTujuan.forEach(tujuan => {
                tambahBarisTujuan(tujuan.deskripsi, tujuan.is_active);
            });
        } else {
            // Jika kosong, berikan 1 baris kosong default
            tambahBarisTujuan();
        }

        // Tampilkan Modal
        modal.classList.remove('hidden');
        setTimeout(() => { modalContent.classList.remove('scale-95'); }, 10);
    }

    // Fungsi Tutup Modal
    function tutupModal() {
        modalContent.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }

    // Fungsi Tambah Baris Input (Add Item)
    function tambahBarisTujuan(deskripsi = '', isActive = true) {
        // Proteksi escape untuk textarea
        const escapedDeskripsi = deskripsi.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        
        const div = document.createElement('div');
        div.className = "flex gap-4 items-start group animate-fade-in";
        
        const statusAktif = (isActive === true || isActive === 1 || isActive === '1') ? 'selected' : '';
        const statusNonAktif = (isActive === false || isActive === 0 || isActive === '0') ? 'selected' : '';

        div.innerHTML = `
            <div class="flex-1">
                <textarea name="deskripsi[]" rows="2" class="w-full border border-gray-300 rounded-xl p-3 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-y transition-all" placeholder="Masukkan deskripsi tujuan pembelajaran...">${escapedDeskripsi}</textarea>
            </div>
            <div class="w-32 shrink-0">
                <select name="status[]" class="w-full border border-gray-300 rounded-lg text-sm px-3 py-2.5 focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                    <option value="aktif" ${statusAktif}>aktif</option>
                    <option value="non-aktif" ${statusNonAktif}>non-aktif</option>
                </select>
            </div>
            <button type="button" onclick="hapusBaris(this)" class="mt-2 text-gray-300 hover:text-red-500 transition-colors p-1.5 rounded-lg hover:bg-red-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        `;
        containerTujuan.appendChild(div);
    }

    // Fungsi Hapus Baris (Dengan SweetAlert Native Confirm)
    function hapusBaris(btn) {
        if(confirm("Are you sure? Hati-hati saat menghapus data ini akan menyebabkan semua yang terkait hilang!")) {
            btn.parentElement.remove();
        }
    }
</script>

<style>
    .animate-fade-in { animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection