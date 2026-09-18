@extends('layouts.erapor')

@section('title', 'Anggota ' . $ekskul->nama_ekskul)

@section('content')
<div class="mb-4 flex items-center gap-4">
    <a href="{{ route('erapor.pembina.ekskul') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-emerald-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Anggota {{ $ekskul->nama_ekskul }}</h1>
</div>

@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Kartu Header -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-12 gap-4 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-500">Nama Ekstrakurikuler</div>
        <div class="col-span-9 text-sm font-extrabold text-gray-900">: {{ $ekskul->nama_ekskul }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Pembina</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $nama_user }}</div>
    </div>
</div>

<form action="{{ route('erapor.pembina.ekskul.simpan', $ekskul->id) }}" method="POST">
    @csrf
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <div class="flex gap-2">
                <!-- Tombol Tambah Anggota (UI Only sementara) -->
                <button type="button" class="flex items-center gap-2 px-4 py-2 bg-emerald-500 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-emerald-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Anggota
                </button>
            </div>
            
            <div class="flex items-center gap-3">
                <!-- Tombol Hapus Anggota (UI Only sementara) -->
                <button type="button" class="flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-600 border border-red-200 rounded-lg text-sm font-bold shadow-sm hover:bg-red-600 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    Hapus Anggota
                </button>
                <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-2 focus:ring-emerald-500 outline-none w-48">
            </div>
        </div>

       <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                    <th class="px-4 py-4 font-extrabold w-12 text-center">No.</th>
                    <th class="px-4 py-4 font-extrabold w-48">Nama</th>
                    <th class="px-4 py-4 font-extrabold w-32 text-center">NIS</th>
                    <th class="px-4 py-4 font-extrabold w-24 text-center">Kelas</th>
                    <th class="px-4 py-4 font-extrabold w-40 text-center">Predikat</th>
                    <th class="px-4 py-4 font-extrabold flex-1">Deskripsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($anggota_list as $index => $siswa)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                    <td class="px-4 py-4 text-sm text-gray-900 font-bold">{{ $siswa->nama_siswa }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600 text-center font-semibold">{{ $siswa->nis }}</td>
                    <td class="px-4 py-4 text-sm text-gray-600 text-center font-bold">{{ $siswa->nama_kelas }}</td>
                    
                    <!-- 🌟 KOLOM PREDIKAT (TUNGGAL) -->
                    <td class="px-4 py-4">
                        <select name="predikat[{{ $siswa->id }}]" id="predikat-{{ $siswa->id }}" onchange="generateDeskripsi({{ $siswa->id }}, '{{ addslashes($siswa->nama_siswa) }}', '{{ addslashes($ekskul->nama_ekskul) }}')" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-emerald-500 outline-none cursor-pointer">
                            <option value="">-- Pilih --</option>
                            <option value="Sangat Baik" {{ $siswa->predikat == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                            <option value="Baik" {{ $siswa->predikat == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Cukup" {{ $siswa->predikat == 'Cukup' ? 'selected' : '' }}>Cukup</option>
                            <option value="Kurang" {{ $siswa->predikat == 'Kurang' ? 'selected' : '' }}>Kurang</option>
                        </select>
                    </td>
                    
                    <!-- 🌟 KOLOM DESKRIPSI (TUNGGAL) -->
                    <td class="px-4 py-4">
                        <textarea name="deskripsi[{{ $siswa->id }}]" id="deskripsi-{{ $siswa->id }}" rows="2" class="w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-emerald-500 outline-none resize-none leading-snug" placeholder="Masukkan deskripsi...">{{ $siswa->deskripsi }}</textarea>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 font-medium">Belum ada anggota di ekstrakurikuler ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4 bg-gray-50 flex items-center justify-between border-t border-gray-100">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="yakin" id="yakin" required class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                <label for="yakin" class="text-sm font-semibold text-gray-700 cursor-pointer">Saya yakin sudah mengisi dengan benar</label>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">Simpan Perubahan</button>
        </div>
    </div>
</form>

<script>
    function generateDeskripsi(siswaId, namaSiswa, namaEkskul) {
        const predikat = document.getElementById('predikat-' + siswaId).value;
        const textarea = document.getElementById('deskripsi-' + siswaId);

        // Ubah format nama jadi Title Case (misal: Budi Santoso)
        let nama = namaSiswa.toLowerCase().replace(/\b[a-z]/g, function(letter) {
            return letter.toUpperCase();
        });

        let teksPredikat = "";
        
        // Logika kata-katanya
        if (predikat === 'Sangat Baik') {
            teksPredikat = "sangat baik dan antusias";
        } else if (predikat === 'Baik') {
            teksPredikat = "menunjukkan perkembangan yang baik";
        } else if (predikat === 'Cukup') {
            teksPredikat = "cukup aktif";
        } else if (predikat === 'Kurang') {
            teksPredikat = "masih perlu motivasi dan bimbingan";
        }

        // Kalau predikat dikosongkan, biarkan deskripsinya utuh / nggak diubah
        if (!predikat) return; 

        // Rangkai kalimat ajaibnya (Nama + Predikat + Nama Ekskul)
        textarea.value = `${nama} ${teksPredikat} dalam mengikuti kegiatan ekstrakurikuler ${namaEkskul}.`;
    }
</script>
@endsection