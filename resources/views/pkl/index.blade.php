@extends('layouts.app')

@section('title', 'Data PKL - Perusahaan')

@section('content')
    <!-- HEADER -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen PKL</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data mitra industri dan penempatan siswa PKL.</p>
        </div>
        <button onclick="openModal('modal-tambah-perusahaan')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Perusahaan
        </button>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <!-- Search -->
        <div class="p-4 sm:px-6 border-b border-gray-100 bg-white">
            <form action="/pkl" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama perusahaan..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-indigo-500 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-bold">Nama Perusahaan & Mitra</th>
                        <th class="py-4 px-6 font-bold text-center">Jumlah Siswa PKL</th>
                        <th class="py-4 px-6 font-bold text-center">Aksi Mapping</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($perusahaans as $index => $p)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-4 px-6 text-center font-medium text-gray-500">{{ $perusahaans->firstItem() + $index }}</td>
                            <td class="py-4 px-6">
                                <div class="font-extrabold text-gray-900 text-base">{{ $p->nama_perusahaan }}</div>
                                <div class="text-[12px] text-gray-500 mt-1 truncate max-w-xs">{{ $p->alamat ?? 'Alamat belum diatur' }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 font-bold rounded-lg border border-blue-100">
                                    {{ $p->pkls_count }} Siswa
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="/pkl/{{ $p->id }}/kelas" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-[13px] font-bold rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Buka Mapping
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-gray-500 font-medium">Belum ada data perusahaan. Klik "Tambah Perusahaan" untuk memulai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH PERUSAHAAN -->
    <div id="modal-tambah-perusahaan" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah-perusahaan')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Tambah Perusahaan Baru</h3>
                </div>
                <form action="/pkl/perusahaan" method="POST">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 bg-gray-50/50 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Perusahaan / Instansi <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_perusahaan" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition"></textarea>
                        </div>
                    </div>
                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-xl px-5 py-2.5 bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">Simpan</button>
                        <button type="button" onclick="closeModal('modal-tambah-perusahaan')" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST SUCCESS -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-4 z-[100] flex items-center p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center w-10 h-10 text-green-700 bg-green-100 rounded-xl mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></div>
            <p class="text-sm font-bold text-gray-900">{{ session('success') }}</p>
        </div>
    @endif

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); }, 10);
        }
        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('opacity-0');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('toast-success')) {
                setTimeout(() => { document.getElementById('toast-success').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { document.getElementById('toast-success').classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
            }
        });
    </script>
@endsection