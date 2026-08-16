@extends('layouts.app')

@section('title', 'Data Siswa PKL')

@section('content')
<style>
    .input-modern { width: 100%; padding: 0.625rem 0.875rem; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; color: #111827; outline: none; transition: all 0.2s ease-in-out; }
    .input-modern:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15); }
</style>

    <!-- HEADER -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="/pkl/{{ $perusahaan->id }}/kelas" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 mb-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Daftar Kelas
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Siswa Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Ditempatkan di: <strong>{{ $perusahaan->nama_perusahaan }}</strong></p>
        </div>
        <button onclick="openModal('modal-tambah-siswa')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Mapping Siswa Baru
        </button>
    </div>

    <!-- TABEL SISWA PKL -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-bold">Identitas Siswa</th>
                        <th class="py-4 px-6 font-bold">Posisi & Penempatan</th>
                        <th class="py-4 px-6 font-bold text-center">Foto</th>
                        <th class="py-4 px-6 font-bold text-center w-40">Aksi & Identitas</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($pkls as $index => $pkl)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-4 px-6 text-center font-medium text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-900">{{ $pkl->siswa->nama_lengkap }}</div>
                                <div class="text-[12px] text-gray-500">NIS: {{ $pkl->siswa->nis }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-gray-700">{{ $pkl->penempatan_1 ?? 'Belum ditentukan' }}</div>
                                <div class="text-[11px] text-gray-400">Baju: {{ $pkl->ukuran_baju ?? '-' }} | Riwayat Sakit: {{ $pkl->riwayat_penyakit ?? 'Aman' }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if($pkl->foto)
                                    <a href="{{ asset('storage/' . $pkl->foto) }}" target="_blank" class="inline-block px-3 py-1 bg-green-50 text-green-700 text-xs font-bold rounded-lg border border-green-200">Lihat Foto</a>
                                @else
                                    <span class="text-xs text-red-500 font-medium bg-red-50 px-2 py-1 rounded-md border border-red-100">Kosong</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- 👁️ 1. Identitas Asli (Read-Only) -->
                                    <button onclick="openModal('modal-info-{{ $pkl->id }}')" class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition" title="Lihat Identitas Asli">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    
                                    <!-- 👕 2. Identitas PKL (Edit) -->
                                    <button onclick="openModal('modal-edit-{{ $pkl->id }}')" class="p-2 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition" title="Formulir PKL (Edit)">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <!-- 🗑️ 3. Hapus Mapping -->
                                    <button onclick="openModal('modal-hapus-{{ $pkl->id }}')" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus dari Perusahaan Ini">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== KUMPULAN MODAL PER SISWA ==================== -->
                        
                        <!-- 1. MODAL IDENTITAS ASLI (READ ONLY) -->
                        <div id="modal-info-{{ $pkl->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm" onclick="closeModal('modal-info-{{ $pkl->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-2xl w-full scale-95 scale-transition">
                                    <div class="bg-blue-50 px-4 pt-5 pb-4 sm:p-6 border-b border-blue-100">
                                        <h3 class="text-xl font-extrabold text-blue-900 flex items-center gap-2">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                            Identitas Asli Siswa
                                        </h3>
                                        <p class="text-[13px] text-blue-700 mt-1">Data ini diambil langsung dari Buku Induk Siswa. Hanya bisa dilihat.</p>
                                    </div>
                                    <div class="px-4 py-5 sm:p-6 bg-white space-y-4 max-h-[60vh] overflow-y-auto custom-scrollbar">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">Nama Lengkap</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->nama_lengkap }}</div></div>
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">NIS / NISN</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->nis }} / {{ $pkl->siswa->nisn ?? '-' }}</div></div>
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">L/P & Tempat Tanggal Lahir</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->jenis_kelamin }} - {{ $pkl->siswa->tempat_lahir }}, {{ $pkl->siswa->tanggal_lahir }}</div></div>
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">Agama</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->agama ?? '-' }}</div></div>
                                            <div class="sm:col-span-2"><label class="block text-[12px] font-bold text-gray-500 uppercase">Alamat Lengkap</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->alamat ?? '-' }}</div></div>
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">No. HP Siswa</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->no_hp_siswa ?? '-' }}</div></div>
                                            <div><label class="block text-[12px] font-bold text-gray-500 uppercase">Nama Ayah / Ibu</label><div class="mt-1 font-semibold text-gray-900 border-b border-gray-100 pb-1">{{ $pkl->siswa->nama_ayah ?? '-' }} / {{ $pkl->siswa->nama_ibu ?? '-' }}</div></div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex justify-end border-t border-gray-100">
                                        <button type="button" onclick="closeModal('modal-info-{{ $pkl->id }}')" class="px-5 py-2.5 bg-gray-900 text-white font-bold rounded-xl hover:bg-gray-800 transition">Tutup Modal</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. MODAL FORMULIR IDENTITAS PKL (BISA DIEDIT) -->
                        <div id="modal-edit-{{ $pkl->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $pkl->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:max-w-2xl w-full scale-95 scale-transition">
                                    <div class="bg-amber-50 px-4 pt-5 pb-4 sm:p-6 border-b border-amber-100">
                                        <h3 class="text-xl font-extrabold text-amber-900 flex items-center gap-2">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            Formulir & Identitas PKL Siswa
                                        </h3>
                                        <p class="text-[13px] text-amber-700 mt-1">Lengkapi kebutuhan penempatan PKL untuk <strong>{{ $pkl->siswa->nama_lengkap }}</strong>.</p>
                                    </div>
                                    <form action="/pkl/{{ $pkl->id }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-4 py-5 sm:p-6 bg-white space-y-4 max-h-[60vh] overflow-y-auto custom-scrollbar">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Ukuran Baju PKL</label>
                                                    <select name="ukuran_baju" class="input-modern">
                                                        <option value="">-- Pilih Ukuran --</option>
                                                        <option value="S" {{ $pkl->ukuran_baju == 'S' ? 'selected' : '' }}>Ukuran S</option>
                                                        <option value="M" {{ $pkl->ukuran_baju == 'M' ? 'selected' : '' }}>Ukuran M</option>
                                                        <option value="L" {{ $pkl->ukuran_baju == 'L' ? 'selected' : '' }}>Ukuran L</option>
                                                        <option value="XL" {{ $pkl->ukuran_baju == 'XL' ? 'selected' : '' }}>Ukuran XL</option>
                                                        <option value="XXL" {{ $pkl->ukuran_baju == 'XXL' ? 'selected' : '' }}>Ukuran XXL</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Riwayat Penyakit / Alergi</label>
                                                    <input type="text" name="riwayat_penyakit" value="{{ $pkl->riwayat_penyakit }}" placeholder="Contoh: Asma, Alergi Seafood" class="input-modern">
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Keinginan Penempatan 1 (Prioritas)</label>
                                                    <input type="text" name="penempatan_1" value="{{ $pkl->penempatan_1 }}" placeholder="Contoh: FrontEnd Web" class="input-modern">
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Keinginan Penempatan 2 (Alternatif)</label>
                                                    <input type="text" name="penempatan_2" value="{{ $pkl->penempatan_2 }}" placeholder="Contoh: UI/UX Design" class="input-modern">
                                                </div>
                                                <div class="sm:col-span-2">
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Pasfoto Berwarna (Format: JPG/PNG, Maks 500KB)</label>
                                                    <div class="border border-gray-300 rounded-xl p-3 flex items-center gap-3">
                                                        <input type="file" name="foto" accept=".jpg, .jpeg, .png" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition cursor-pointer outline-none">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                                            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-amber-600 text-white font-bold rounded-xl hover:bg-amber-700 transition">Simpan Formulir</button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $pkl->id }}')" class="w-full sm:w-auto px-5 py-2.5 bg-white text-gray-700 border border-gray-300 font-bold rounded-xl hover:bg-gray-50 transition">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- 3. MODAL HAPUS MAPPING -->
                        <div id="modal-hapus-{{ $pkl->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $pkl->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    <form action="/pkl/{{ $pkl->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                                            <div class="sm:flex sm:items-start flex-col sm:flex-row items-center text-center sm:text-left">
                                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                </div>
                                                <div class="sm:ml-4">
                                                    <h3 class="text-lg font-bold text-gray-900">Batalkan Mapping?</h3>
                                                    <p class="text-sm text-gray-500 mt-2">Yakin menghapus <strong>{{ $pkl->siswa->nama_lengkap }}</strong> dari perusahaan ini?</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 bg-red-600 text-white font-bold hover:bg-red-700 transition sm:w-auto">Ya, Hapus Mapping</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $pkl->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition sm:w-auto">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-gray-500 font-medium">Belum ada siswa yang ditempatkan di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH SISWA KE PERUSAHAAN (MAPPING) -->
    <div id="modal-tambah-siswa" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah-siswa')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Mapping Siswa Baru</h3>
                    <p class="text-[13px] text-gray-500 mt-1">Pilih siswa yang akan ditempatkan di <strong>{{ $perusahaan->nama_perusahaan }}</strong>.</p>
                </div>
                <form action="/pkl/mapping" method="POST">
                    @csrf
                    <input type="hidden" name="perusahaan_id" value="{{ $perusahaan->id }}">
                    <div class="px-4 py-5 sm:p-6 bg-gray-50/50 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Siswa (Belum Mapping):</label>
                            <select name="siswa_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition" required>
                                <option value="" disabled selected>-- Pilih Siswa Kelas {{ $kelas->nama_kelas }} --</option>
                                @forelse($siswaTersedia as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_lengkap }} (NIS: {{ $s->nis }})</option>
                                @empty
                                    <option value="" disabled>Semua siswa di kelas ini sudah mendapat tempat PKL.</option>
                                @endforelse
                            </select>
                        </div>
                    </div>
                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-xl px-5 py-2.5 bg-indigo-600 text-white font-bold hover:bg-indigo-700 transition">Simpan Mapping</button>
                        <button type="button" onclick="closeModal('modal-tambah-siswa')" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-gray-700 font-bold hover:bg-gray-50 transition">Batal</button>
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
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); setTimeout(() => { document.getElementById(id).classList.remove('opacity-0'); }, 10); }
        function closeModal(id) { document.getElementById(id).classList.add('opacity-0'); setTimeout(() => { document.getElementById(id).classList.add('hidden'); }, 300); }
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('toast-success')) {
                setTimeout(() => { document.getElementById('toast-success').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { document.getElementById('toast-success').classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
            }
        });
    </script>
@endsection