@extends('layouts.app')

@section('title', 'Data Alumni & Tracer Study')

@section('content')
<style>
    /* CSS Murni pengganti @apply Tailwind */
    .input-modern {
        width: 100%;
        padding: 0.625rem 0.875rem;
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #111827;
        outline: none;
        transition: all 0.2s ease-in-out;
    }
    .input-modern:focus {
        border-color: #4f46e5; /* Warna Indigo */
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
    .input-modern::placeholder { color: #9ca3af; }
</style>

    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Alumni & Tracer Study</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data kelulusan dan penelusuran tamatan (Bekerja, Kuliah, Wirausaha).</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
            <!-- 🌟 BARU: Tombol Batal Tarik Data -->
            <button onclick="openModal('modal-batal-tarik')" class="w-full sm:w-auto justify-center bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 hover:text-red-700 font-bold py-2.5 px-5 rounded-xl transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Batal Tarik</span>
            </button>
            
            <!-- Tombol Tarik Data Kelas XII -->
            <button onclick="openModal('modal-tarik-alumni')" class="w-full sm:w-auto justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                <span>Tarik Lulusan Kelas XII</span>
            </button>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <!-- Toolbar (Search Form) -->
        <div class="p-4 sm:px-6 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-center bg-white">
            <form action="/alumni" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS alumni..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <!-- Area Tabel (Responsive) -->
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Identitas & Tahun Lulus</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Kontak Terkini</th>
                        <th class="py-4 px-4 sm:px-6 font-bold text-center">Status (Tracer)</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-24 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($alumnis as $index => $alumni)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-3.5 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $alumnis->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="font-bold text-gray-900">{{ $alumni->nama_lengkap }}</div>
                                <div class="text-[12px] text-gray-500 font-medium">NIS: {{ $alumni->nis ?? '-' }} • Lulus: <span class="font-bold">{{ $alumni->tahun_lulus }}</span></div>
                            </td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="text-gray-700 font-medium">{{ $alumni->no_hp_aktif ?? 'Belum ada No. HP' }}</div>
                                <div class="text-[12px] text-gray-500">{{ $alumni->alamat_sekarang ?? 'Belum ada domisili' }}</div>
                            </td>
                            <td class="py-3.5 px-4 sm:px-6 text-center">
                                @php
                                    // Logika Warna Badge Tracer Study
                                    $badgeColor = 'bg-gray-100 text-gray-600 border-gray-200'; 
                                    if($alumni->status_kegiatan == 'Bekerja') $badgeColor = 'bg-green-100 text-green-700 border-green-200';
                                    elseif($alumni->status_kegiatan == 'Kuliah') $badgeColor = 'bg-blue-100 text-blue-700 border-blue-200';
                                    elseif($alumni->status_kegiatan == 'Wirausaha') $badgeColor = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                    elseif($alumni->status_kegiatan == 'Mencari Kerja') $badgeColor = 'bg-red-100 text-red-700 border-red-200';
                                @endphp
                                <span class="px-3 py-1.5 {{ $badgeColor }} rounded-lg text-[11px] font-bold border uppercase tracking-wider inline-block">
                                    {{ $alumni->status_kegiatan }}
                                </span>
                                @if(in_array($alumni->status_kegiatan, ['Bekerja', 'Kuliah', 'Wirausaha']) && $alumni->nama_instansi)
                                    <div class="text-[11px] font-medium text-gray-500 mt-1 truncate max-w-[150px] mx-auto" title="{{ $alumni->nama_instansi }}">{{ $alumni->nama_instansi }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openModal('modal-edit-{{ $alumni->id }}')" class="p-2 sm:p-1.5 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg sm:rounded-md transition" title="Edit Tracer Study">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button onclick="openModal('modal-hapus-{{ $alumni->id }}')" class="p-2 sm:p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg sm:rounded-md transition" title="Hapus Data Alumni">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== MODAL EDIT TRACER STUDY ==================== -->
                        <div id="modal-edit-{{ $alumni->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $alumni->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[95vh] sm:max-h-[90vh]">
                                    
                                    <div class="bg-white px-4 pt-5 pb-3 sm:px-6 border-b border-gray-100 shrink-0">
                                        <h3 class="text-xl font-extrabold text-gray-900">Penelusuran Tamatan (Tracer)</h3>
                                        <p class="text-[13px] text-gray-500 mt-1">Perbarui status kegiatan dan kontak <strong>{{ $alumni->nama_lengkap }}</strong>.</p>
                                    </div>

                                    <form action="/alumni/{{ $alumni->id }}" method="POST" class="flex flex-col overflow-hidden h-full">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-4 py-5 sm:p-6 overflow-y-auto custom-scrollbar bg-gray-50/30 flex-1 space-y-6">
                                            
                                            <!-- Kontak Update -->
                                            <div>
                                                <h4 class="text-sm font-bold text-gray-800 mb-3 border-b pb-2">A. Update Kontak Domisili</h4>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">No. WhatsApp Aktif</label><input type="text" name="no_hp_aktif" value="{{ $alumni->no_hp_aktif }}" class="input-modern"></div>
                                                    <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Email</label><input type="email" name="email_aktif" value="{{ $alumni->email_aktif }}" class="input-modern"></div>
                                                    <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Alamat Domisili Sekarang</label><textarea name="alamat_sekarang" rows="2" class="input-modern">{{ $alumni->alamat_sekarang }}</textarea></div>
                                                </div>
                                            </div>

                                            <!-- Form Tracer Study -->
                                            <div>
                                                <h4 class="text-sm font-bold text-gray-800 mb-3 border-b pb-2">B. Status Pasca Kelulusan</h4>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div class="sm:col-span-2">
                                                        <label class="block text-[13px] font-semibold text-gray-700 mb-1">Status Kegiatan Terkini <span class="text-red-500">*</span></label>
                                                        <select name="status_kegiatan" class="input-modern" required>
                                                            <option value="Belum Ada Data" {{ $alumni->status_kegiatan == 'Belum Ada Data' ? 'selected' : '' }}>Belum Ada Data</option>
                                                            <option value="Bekerja" {{ $alumni->status_kegiatan == 'Bekerja' ? 'selected' : '' }}>Bekerja (Karyawan/Pegawai)</option>
                                                            <option value="Kuliah" {{ $alumni->status_kegiatan == 'Kuliah' ? 'selected' : '' }}>Melanjutkan Pendidikan (Kuliah)</option>
                                                            <option value="Wirausaha" {{ $alumni->status_kegiatan == 'Wirausaha' ? 'selected' : '' }}>Wirausaha / Membuka Usaha</option>
                                                            <option value="Mencari Kerja" {{ $alumni->status_kegiatan == 'Mencari Kerja' ? 'selected' : '' }}>Belum / Sedang Mencari Kerja</option>
                                                        </select>
                                                    </div>
                                                    <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Nama Instansi / Perusahaan / Kampus / Nama Usaha</label><input type="text" name="nama_instansi" value="{{ $alumni->nama_instansi }}" placeholder="Isi jika statusnya Bekerja/Kuliah/Wirausaha" class="input-modern"></div>
                                                    <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Jabatan / Jurusan Kuliah</label><input type="text" name="posisi_jurusan" value="{{ $alumni->posisi_jurusan }}" placeholder="Cth: Staff Admin / S1 Teknik" class="input-modern"></div>
                                                    <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Tahun Masuk (Mulai)</label><input type="text" name="tahun_masuk_instansi" value="{{ $alumni->tahun_masuk_instansi }}" placeholder="Cth: 2026" class="input-modern"></div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                                            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-5 py-3 sm:py-2.5 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition sm:w-auto sm:text-sm">
                                                Simpan Tracer Study
                                            </button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $alumni->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 sm:py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== MODAL HAPUS ALUMNI ==================== -->
                        <div id="modal-hapus-{{ $alumni->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $alumni->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    <form action="/alumni/{{ $alumni->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                                            <div class="sm:flex sm:items-start flex-col sm:flex-row items-center text-center sm:text-left">
                                                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                                    <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                                </div>
                                                <div class="sm:ml-4">
                                                    <h3 class="text-lg font-bold text-gray-900">Hapus Permanen?</h3>
                                                    <p class="text-sm text-gray-500 mt-2">Yakin menghapus <strong>{{ $alumni->nama_lengkap }}</strong> dari daftar alumni? (Siswa akan dikembalikan ke Data Siswa Aktif)</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $alumni->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-500 font-medium text-sm">
                                Belum ada data alumni yang tercatat. Silakan lakukan proses tarik lulusan dari menu Kelas XII.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($alumnis->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
                {{ $alumnis->links() }}
            </div>
        @endif
    </div>

    <!-- ==================== MODAL TARIK DATA LULUSAN KELAS XII ==================== -->
    <div id="modal-tarik-alumni" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tarik-alumni')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Tarik Data Lulusan</h3>
                    <p class="text-[13px] text-gray-500 mt-1">Pilih Rombel kelas 12 yang akan diluluskan secara massal. Data siswa akan pindah ke daftar Alumni.</p>
                </div>

                <form action="/alumni/tarik-data" method="POST">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 bg-gray-50/50">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas XII Aktif:</label>
                        <select name="kelas_id" class="input-modern" required>
                            <option value="" disabled selected>-- Pilih Kelas --</option>
                            @forelse($kelasXII as $kls)
                                <option value="{{ $kls->id }}">{{ $kls->nama_kelas }} ({{ $kls->siswas_count ?? 0 }} Siswa)</option>
                            @empty
                                <option value="" disabled>Tidak ada rombel kelas XII di Tahun Ajaran ini</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition sm:w-auto">Proses Kelulusan</button>
                        <button type="button" onclick="closeModal('modal-tarik-alumni')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 🌟 BARU: MODAL BATAL TARIK DATA (UNDO) 🌟 -->
    <div id="modal-batal-tarik" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-batal-tarik')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform sm:max-w-md w-full scale-transition">
                
                <div class="bg-red-50 px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-red-100">
                    <h3 class="text-lg font-bold text-red-700 flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Batal Tarik Data
                    </h3>
                    <p class="text-[13px] text-red-600 mt-1">Gunakan fitur ini jika terjadi kesalahan. Siswa yang ditarik dari kelas tersebut akan dikembalikan ke Data Siswa dan dihapus dari Alumni.</p>
                </div>

                <form action="/alumni/batal-tarik" method="POST" onsubmit="return confirm('Peringatan: Aksi ini akan menghapus data alumni dari kelas tersebut dan mengembalikannya ke Data Siswa. Lanjutkan?');">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 bg-white">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas yang Ingin Dibatalkan:</label>
                        <select name="kelas_id" class="input-modern border-red-300 focus:border-red-500 focus:ring-red-200" required>
                            <option value="" disabled selected>-- Pilih Kelas XII --</option>
                            @forelse($kelasXII as $kls)
                                <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                            @empty
                                <option value="" disabled>Tidak ada rombel kelas XII di Tahun Ajaran ini</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto">Batal Tarik (Undo)</button>
                        <button type="button" onclick="closeModal('modal-batal-tarik')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-700 bg-green-100 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="ml-3 mr-2 flex-1">
                <h4 class="text-sm font-extrabold text-gray-900">Berhasil!</h4>
                <p class="text-[13px] font-medium text-gray-500">{{ session('success') }}</p>
            </div>
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div id="toast-error" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-red-600 bg-red-100 rounded-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-3 mr-2 flex-1">
                <h4 class="text-sm font-extrabold text-gray-900">Oops!</h4>
                <p class="text-[13px] font-medium text-gray-500">{{ session('error') ?? $errors->first() }}</p>
            </div>
        </div>
    @endif

    <!-- Script Modal & Toast -->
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
            const toastSuccess = document.getElementById('toast-success');
            const toastError = document.getElementById('toast-error');
            if (toastSuccess) {
                setTimeout(() => { toastSuccess.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { toastSuccess.classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
            }
            if (toastError) {
                setTimeout(() => { toastError.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { toastError.classList.add('translate-x-[150%]', 'opacity-0'); }, 5000);
            }
        });
    </script>
@endsection