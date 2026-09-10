@extends('layouts.erapor')

@section('title', 'Dimensi Profil Pelajar Pancasila')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dimensi Profil</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data dimensi Profil Pelajar Pancasila (P5) untuk penilaian rapor ko-kurikuler.</p>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-maarif-700 hover:bg-maarif-800 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Dimensi
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center shrink-0"><svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></div>
            {{ session('success') }}
        </div>
    @endif

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.dimensi') }}" method="GET" class="relative w-full sm:max-w-md flex items-center">
                <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama dimensi..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[500px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Dimensi</th>
                        <th class="px-6 py-4 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($dimensi as $index => $d)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            <td class="px-6 py-4 text-center font-bold text-gray-500 text-sm">{{ $dimensi->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $d->nama_dimensi }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit -->
                                    <button onclick="openEditModal({{ $d->id }}, '{{ addslashes($d->nama_dimensi) }}')" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('erapor.dimensi.destroy', $d->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus dimensi ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-12 text-center text-gray-500 font-medium text-sm">Belum ada data Dimensi Profil.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($dimensi->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $dimensi->links() }}</div> @endif
    </div>

    <!-- ============================================== -->
    <!-- 🌟 MODAL TAMBAH DIMENSI -->
    <!-- ============================================== -->
    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Tambah Dimensi</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('erapor.dimensi.store') }}" method="POST" class="p-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Dimensi</label>
                    <input type="text" name="nama_dimensi" required placeholder="Contoh: Bergotong royong..." class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-maarif-600 outline-none">
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="px-5 py-2 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-maarif-700 text-white font-bold rounded-xl shadow-sm hover:bg-maarif-800">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- 🌟 MODAL EDIT DIMENSI -->
    <!-- ============================================== -->
    <div id="modalEdit" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Edit Dimensi</h3>
                <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form id="formEdit" method="POST" class="p-6">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Dimensi</label>
                    <input type="text" id="edit_nama_dimensi" name="nama_dimensi" required class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-600 outline-none">
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="px-5 py-2 text-gray-600 font-bold hover:bg-gray-100 rounded-xl">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white font-bold rounded-xl shadow-sm hover:bg-blue-700">Update Data</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, nama_dimensi) {
            document.getElementById('edit_nama_dimensi').value = nama_dimensi;
            document.getElementById('formEdit').action = '/e-rapor/dimensi/' + id;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
@endsection