@extends('layouts.erapor')

@section('title', 'Data Ekstrakurikuler')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Ekstrakurikuler</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data kegiatan ekstrakurikuler, pembina, dan pemetaan (mapping) siswa.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-maarif-700 hover:bg-maarif-800 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Ekstrakurikuler
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0"><svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></div>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.ekstrakurikuler') }}" method="GET" class="relative w-full sm:max-w-md flex items-center">
                <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama ekstrakurikuler..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Ekstrakurikuler</th>
                        <th class="px-6 py-4 font-bold">Pembina (Guru)</th>
                        <th class="px-6 py-4 font-bold text-center">Anggota</th>
                        <th class="px-6 py-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($ekskul as $index => $e)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $ekskul->firstItem() + $index }}</td>
                            <td class="px-6 py-4"><div class="font-bold text-gray-900 text-sm">{{ $e->nama_ekskul ?? $e->nama_ekstrakurikuler }}</div></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-maarif-50 text-maarif-700 flex items-center justify-center font-bold text-[10px]">
                                        {{ strtoupper(substr($e->pembina->name ?? 'G', 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-700 text-sm">{{ $e->pembina->name ?? 'Belum Ditentukan' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold border border-gray-200">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    {{ $e->siswas_count ?? 0 }} Siswa
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Aksi Mapping -->
                                    <a href="{{ route('erapor.ekstrakurikuler.mapping', $e->id) }}" class="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 border border-indigo-100 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                        Mapping
                                    </a>
                                    
                                    <!-- Aksi Edit -->
                                    <button onclick="openEditModal({{ $e->id }}, '{{ $e->nama_ekskul }}', '{{ $e->pembina_id }}')" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <!-- Aksi Hapus -->
                                    <form action="{{ route('erapor.ekstrakurikuler.destroy', $e->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus Ekstrakurikuler ini? Seluruh data anggota akan ikut terhapus!');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-16 text-center text-gray-500 text-sm">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($ekskul->hasPages()) <div class="px-6 py-4 border-t border-gray-100">{{ $ekskul->links() }}</div> @endif
    </div>

    <!-- MODAL TAMBAH -->
    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Tambah Ekstrakurikuler</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('erapor.ekstrakurikuler.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Ekstrakurikuler</label>
                        <input type="text" name="nama_ekskul" required placeholder="Contoh: Pramuka..." class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-maarif-600">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Guru Pembina</label>
                        <select name="pembina_id" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-maarif-600">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($guru as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-maarif-700 text-white font-bold rounded-xl shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="modalEdit" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Edit Ekstrakurikuler</h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form id="formEdit" method="POST" class="p-6">
                @csrf @method('PUT')
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Ekstrakurikuler</label>
                        <input type="text" id="edit_nama_ekskul" name="nama_ekskul" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-maarif-600">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Guru Pembina</label>
                        <select id="edit_pembina_id" name="pembina_id" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-maarif-600">
                            @foreach($guru as $g) <option value="{{ $g->id }}">{{ $g->name }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl shadow-sm">Update Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- JS Untuk Modal Edit -->
    <script>
        function openEditModal(id, nama, pembina_id) {
            document.getElementById('edit_nama_ekskul').value = nama;
            document.getElementById('edit_pembina_id').value = pembina_id;
            document.getElementById('formEdit').action = '/e-rapor/ekstrakurikuler/' + id;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
@endsection