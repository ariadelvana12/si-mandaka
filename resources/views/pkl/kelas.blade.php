@extends('layouts.app')

@section('title', 'Mapping Kelas PKL')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="/pkl" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Perusahaan
            </a>
            <h1 class="text-2xl font-bold text-gray-900">{{ $perusahaan->nama_perusahaan }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Pilih kelas untuk melihat siswa yang ditempatkan di sini.</p>
        </div>
        
        <!-- 🌟 INI YANG DIUBAH: Menjadi Dua Tombol (Manual & Massal) -->
        <div class="flex flex-col sm:flex-row gap-2">
            <!-- Tombol Tarik Manual -->
            <button onclick="openModal('modal-pilih-manual')" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center justify-center gap-2 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                Tarik Manual
            </button>
            <!-- Tombol Tarik Massal -->
            <button onclick="openModal('modal-pilih-kelas')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center justify-center gap-2 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Tarik Massal
            </button>
        </div>
    </div>

    <!-- Grid Kelas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($kelasMapped as $kls)
            <div class="relative bg-white border border-gray-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition hover:border-indigo-200 group">
                
                <!-- 🌟 TOMBOL EDIT & DELETE DI POJOK KANAN ATAS 🌟 -->
                <div class="absolute top-4 right-4 flex items-center gap-1.5 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                    <a href="/pkl/{{ $perusahaan->id }}/kelas/{{ $kls->id }}" class="p-1.5 text-amber-500 bg-amber-50 hover:bg-amber-100 rounded-lg transition" title="Edit Data Siswa">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </a>
                    <button type="button" onclick="openModal('modal-hapus-kelas-{{ $kls->id }}')" class="p-1.5 text-red-500 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus Kelas dari Perusahaan">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>

                <h3 class="text-lg font-extrabold text-gray-900 mb-4 flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center font-bold border border-indigo-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    {{ $kls->nama_kelas }}
                </h3>
                <a href="/pkl/{{ $perusahaan->id }}/kelas/{{ $kls->id }}" class="block w-full text-center py-2.5 bg-gray-50 hover:bg-indigo-600 hover:text-white text-gray-700 font-bold rounded-xl transition border border-gray-200 hover:border-transparent text-[13px]">
                    Buka Daftar Siswa
                </a>

                <!-- MODAL HAPUS KELAS MAPPING -->
                <div id="modal-hapus-kelas-{{ $kls->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-kelas-{{ $kls->id }}')"></div>
                    <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                            <form action="/pkl/{{ $perusahaan->id }}/kelas/{{ $kls->id }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                                    <div class="sm:flex sm:items-start flex-col sm:flex-row items-center text-center sm:text-left">
                                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                        </div>
                                        <div class="sm:ml-4">
                                            <h3 class="text-lg font-bold text-gray-900">Hapus Mapping Kelas?</h3>
                                            <p class="text-[13px] text-gray-500 mt-2">Yakin ingin menghapus seluruh siswa kelas <strong class="text-gray-800">{{ $kls->nama_kelas }}</strong> dari perusahaan ini? (Siswa akan dikembalikan ke status belum magang).</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                                    <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-red-600 text-white font-bold hover:bg-red-700 transition sm:w-auto text-sm">Ya, Hapus Semua</button>
                                    <button type="button" onclick="closeModal('modal-hapus-kelas-{{ $kls->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition sm:w-auto text-sm">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-10 text-center border border-gray-200 shadow-sm">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                <h3 class="text-lg font-bold text-gray-900">Belum ada kelas yang di-mapping</h3>
                <p class="text-sm text-gray-500 mt-1">Klik tombol "Tarik Data" di atas untuk mulai memasukkan siswa ke perusahaan ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal Pilih Kelas (Tarik MASSAL) -->
    <div id="modal-pilih-kelas" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-pilih-kelas')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Tarik Data Siswa (Massal)</h3>
                </div>
                
                <form action="/pkl/{{ $perusahaan->id }}/tarik-kelas" method="POST" onsubmit="return confirm('Yakin ingin menarik semua siswa dari kelas ini ke perusahaan {{ $perusahaan->nama_perusahaan }}?');">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 bg-gray-50/50">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih kelas yang akan ditarik siswanya:</label>
                        <select name="kelas_id" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach($semuaKelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <p class="text-[13px] text-gray-500 mt-3 leading-snug">
                            Sistem akan otomatis mengambil semua siswa dari kelas ini yang <strong>belum memiliki tempat PKL</strong>, lalu memindahkannya ke <strong>{{ $perusahaan->nama_perusahaan }}</strong>.
                        </p>
                    </div>
                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-xl px-5 py-2.5 bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">Tarik Siswa Sekarang</button>
                        <button type="button" onclick="closeModal('modal-pilih-kelas')" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 🌟 TAMBAHAN: Modal Pilih Kelas (Tarik MANUAL) -->
    <div id="modal-pilih-manual" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-pilih-manual')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Tarik Data Siswa (Manual)</h3>
                </div>
                <!-- Redirect ke halaman Daftar Siswa -->
                <form onsubmit="event.preventDefault(); window.location.href='/pkl/{{ $perusahaan->id }}/kelas/' + this.kelas_id.value;">
                    <div class="px-4 py-5 sm:p-6 bg-gray-50/50">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih kelas yang akan dikelola:</label>
                        <select name="kelas_id" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @foreach($semuaKelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <p class="text-[13px] text-gray-500 mt-3 leading-snug">Sistem akan membuka daftar siswa, Anda bisa mencentang/memilih siswa mana saja secara spesifik.</p>
                    </div>
                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-xl px-5 py-2.5 bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">Buka Daftar Siswa</button>
                        <button type="button" onclick="closeModal('modal-pilih-manual')" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-4 z-[100] flex items-center p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center w-10 h-10 text-green-700 bg-green-100 rounded-xl mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></div>
            <p class="text-sm font-bold text-gray-900">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div id="toast-error" class="fixed top-4 right-4 z-[100] flex items-center p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 rounded-xl mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
            <p class="text-sm font-bold text-gray-900">{{ session('error') }}</p>
        </div>
    @endif

    <script>
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); setTimeout(() => { document.getElementById(id).classList.remove('opacity-0'); }, 10); }
        function closeModal(id) { document.getElementById(id).classList.add('opacity-0'); setTimeout(() => { document.getElementById(id).classList.add('hidden'); }, 300); }
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('toast-success')) {
                setTimeout(() => { document.getElementById('toast-success').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { document.getElementById('toast-success').classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
            }
            if (document.getElementById('toast-error')) {
                setTimeout(() => { document.getElementById('toast-error').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { document.getElementById('toast-error').classList.add('translate-x-[150%]', 'opacity-0'); }, 5000); 
            }
        });
    </script>
@endsection