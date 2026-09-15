@extends('layouts.erapor')

@section('title', 'Data Kegiatan')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Kegiatan</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data kegiatan Ko-Kurikuler (Profil Pelajar Pancasila) sekolah.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-maarif-700 hover:bg-maarif-800 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Kegiatan
        </button>
    </div>

    @if(session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-sm text-gray-600 font-medium">
                Tampilkan <span class="font-bold text-gray-900 px-2 py-1 bg-white border border-gray-200 rounded-lg shadow-sm">10</span> data
            </div>
            <form action="{{ route('erapor.kegiatan') }}" method="GET" class="relative w-full sm:w-72">
                <svg class="w-5 h-5 absolute left-3.5 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold w-1/4">Tema</th>
                        <th class="px-6 py-4 font-bold w-1/4">Nama Kegiatan</th>
                        <th class="px-6 py-4 font-bold">Deskripsi</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kegiatan as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $kegiatan->firstItem() + $index }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-maarif-50 text-maarif-700 text-xs font-bold rounded-lg border border-maarif-100">
                                    {{ $k->tema }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-sm">{{ $k->nama_kegiatan }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 leading-relaxed">
                                {{ Str::limit($k->deskripsi, 50, '...') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openDetailModal('{{ addslashes($k->tema) }}', '{{ addslashes($k->nama_kegiatan) }}', '{{ addslashes($k->deskripsi) }}')" class="flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white border border-emerald-200 hover:border-emerald-500 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm" title="Detail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Detail
                                    </button>
                                    
                                    <button onclick="openEditModal({{ $k->id }}, '{{ addslashes($k->tema) }}', '{{ addslashes($k->nama_kegiatan) }}', '{{ addslashes($k->deskripsi) }}')" class="flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white border border-amber-200 hover:border-amber-500 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm" title="Edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        Edit
                                    </button>

                                    <form action="{{ route('erapor.kegiatan.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 hover:border-red-600 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm" title="Hapus">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data kegiatan yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kegiatan->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $kegiatan->links() }}</div> @endif
    </div>

    <div id="modalDetail" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Detail Kegiatan
                </h3>
                <button onclick="document.getElementById('modalDetail').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="p-6 space-y-5 text-sm">
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tema Kegiatan</span>
                    <span class="inline-block px-3 py-1.5 bg-maarif-50 text-maarif-700 font-bold rounded-lg border border-maarif-100" id="det_tema"></span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Nama Kegiatan</span>
                    <span class="block font-bold text-gray-900 text-base" id="det_nama"></span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Deskripsi Kegiatan</span>
                    <div class="p-4 bg-gray-50 border border-gray-100 rounded-xl text-gray-700 leading-relaxed" id="det_deskripsi"></div>
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-100 flex justify-end bg-gray-50/50">
                <button onclick="document.getElementById('modalDetail').classList.add('hidden')" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white font-bold text-sm rounded-xl transition-colors shadow-sm">Tutup</button>
            </div>
        </div>
    </div>

    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Tambah Kegiatan P5</h3>
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('erapor.kegiatan.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tema Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" name="tema" required placeholder="Contoh: Gaya Hidup Berkelanjutan..." class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kegiatan" required placeholder="Contoh: Membuat Kompos dari Sampah..." class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Deskripsi Kegiatan <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" required placeholder="Jelaskan secara singkat kegiatan ini..." rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 bg-gray-50 focus:bg-white transition-colors"></textarea>
                    </div>
                    
                    <div class="pt-4 flex items-start gap-3 border-t border-gray-100">
                        <div class="flex items-center h-5">
                            <input type="checkbox" id="checkTambah" required class="w-5 h-5 text-maarif-600 rounded border-gray-300 focus:ring-maarif-500 cursor-pointer">
                        </div>
                        <label for="checkTambah" class="text-sm font-medium text-gray-700 cursor-pointer select-none">Saya yakin sudah mengisi data kegiatan ini dengan benar dan sesuai.</label>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold text-sm hover:bg-gray-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">Simpan Kegiatan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalEdit" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Edit Kegiatan P5</h3>
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form id="formEdit" method="POST" class="p-6">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tema Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_tema" name="tema" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" id="edit_nama" name="nama_kegiatan" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Deskripsi Kegiatan <span class="text-red-500">*</span></label>
                        <textarea id="edit_deskripsi" name="deskripsi" required rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 bg-gray-50 focus:bg-white transition-colors"></textarea>
                    </div>
                    
                    <div class="pt-4 flex items-start gap-3 border-t border-gray-100">
                        <div class="flex items-center h-5">
                            <input type="checkbox" id="checkEdit" required class="w-5 h-5 text-amber-500 rounded border-gray-300 focus:ring-amber-500 cursor-pointer">
                        </div>
                        <label for="checkEdit" class="text-sm font-medium text-gray-700 cursor-pointer select-none">Saya yakin perubahan data ini sudah benar.</label>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold text-sm hover:bg-gray-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">Update Kegiatan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openDetailModal(tema, nama, deskripsi) {
            document.getElementById('det_tema').innerText = tema;
            document.getElementById('det_nama').innerText = nama;
            document.getElementById('det_deskripsi').innerText = deskripsi;
            document.getElementById('modalDetail').classList.remove('hidden');
        }

        function openEditModal(id, tema, nama, deskripsi) {
            document.getElementById('edit_tema').value = tema;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_deskripsi').value = deskripsi;
            // Uncheck box setiap buka modal edit
            document.getElementById('checkEdit').checked = false; 
            document.getElementById('formEdit').action = '/e-rapor/kegiatan/' + id;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
@endsection