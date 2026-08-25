@extends('layouts.app')

@section('title', 'Manajemen PKL')

@section('content')

@php
    // 🌟 DETEKSI ROLE PENGGUNA
    $userRoles = auth()->check() && is_array(auth()->user()->role) ? auth()->user()->role : (is_string(auth()->user()->role) ? json_decode(auth()->user()->role, true) : []);
    $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
    
    // 🌟 JIKA BUKAN ADMIN: CARI DATA SISWA & DATA TABEL PKL
    $siswaPribadi = null;
    $pklRecord = null;
    $pklId = null;
    $perusahaanName = 'Belum ditentukan'; 
    $fotoValid = null;
    
    if(!$isAdminOrGuru) {
        $siswaPribadi = \App\Models\Siswa::with('kelas')->where('nis', auth()->user()->email)->orWhere('nama_lengkap', auth()->user()->name)->first();
        
        if($siswaPribadi) {
            $pklRecord = \Illuminate\Support\Facades\DB::table('pkls')->where('siswa_id', $siswaPribadi->id)->first();
            
            if($pklRecord) {
                $pklId = $pklRecord->id;
                $pt = \Illuminate\Support\Facades\DB::table('perusahaans')->where('id', $pklRecord->perusahaan_id)->first();
                if($pt) {
                    $perusahaanName = $pt->nama_perusahaan;
                }
            }
            $fotoValid = $pklRecord->foto ?? $pklRecord->pasfoto ?? $siswaPribadi->foto ?? $siswaPribadi->pasfoto ?? null;
        }
    }
@endphp

@if(!$isAdminOrGuru)
    <!-- ========================================== -->
    <!-- 🌟 TAMPILAN EKSKLUSIF SISWA / SEKRETARIS 🌟 -->
    <!-- ========================================== -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data PKL Saya</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Informasi penempatan Praktik Kerja Lapangan (PKL) Anda.</p>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/50 text-slate-500 text-[12px] font-bold uppercase tracking-wider border-b border-gray-100">
                        <th class="py-4 px-6 w-10 text-center"><input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-not-allowed" disabled></th>
                        <th class="py-4 px-2 w-12 text-center">NO</th>
                        <th class="py-4 px-6">IDENTITAS SISWA</th>
                        <th class="py-4 px-6">POSISI & PENEMPATAN</th>
                        <th class="py-4 px-6 text-center">FOTO</th>
                        <th class="py-4 px-6 text-center">AKSI & IDENTITAS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if($siswaPribadi && $pklRecord)
                        <tr class="hover:bg-slate-50/50 transition bg-white group">
                            <td class="py-4 px-6 text-center"><input type="checkbox" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer"></td>
                            <td class="py-4 px-2 text-center font-bold text-blue-500 text-[15px]">1</td>
                            <td class="py-4 px-6">
                                <div class="font-extrabold text-slate-900 text-[15px]">{{ $siswaPribadi->nama_lengkap }}</div>
                                <div class="text-[13px] font-medium text-slate-500 mt-0.5">NIS: {{ $siswaPribadi->nis }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800 text-[14px]">{{ $pklRecord->penempatan_1 ?? 'Belum ditentukan' }}</div>
                                <div class="text-[13px] font-medium text-slate-400 mt-0.5">
                                    Baju: {{ $pklRecord->ukuran_baju ?? '-' }} | Sakit: {{ empty($pklRecord->riwayat_penyakit) ? 'Aman' : $pklRecord->riwayat_penyakit }}
                                </div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @if(!empty($fotoValid))
                                    <a href="{{ asset('storage/' . $fotoValid) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $fotoValid) }}" alt="Foto" class="w-10 h-10 rounded-lg object-cover mx-auto shadow-sm border border-gray-200 hover:opacity-80 transition cursor-pointer">
                                    </a>
                                @else
                                    <span class="inline-flex bg-red-50 text-red-500 border border-red-100/50 px-3 py-1.5 rounded-lg text-[12px] font-bold tracking-wide">Kosong</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2.5">
                                    <button type="button" onclick="openModal('modal-detail-pkl-siswa')" class="w-[34px] h-[34px] flex items-center justify-center bg-blue-50 text-blue-600 hover:bg-blue-100 rounded-lg transition-colors" title="Lihat Buku Induk">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </button>
                                    <button type="button" onclick="openModal('modal-edit-pkl-siswa')" class="w-[34px] h-[34px] flex items-center justify-center bg-amber-50 text-amber-500 hover:bg-amber-100 rounded-lg transition-colors" title="Formulir PKL (Edit)">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button type="button" onclick="alert('Peringatan: Siswa tidak diizinkan menghapus data PKL.')" class="w-[34px] h-[34px] flex items-center justify-center bg-red-50 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-sm font-bold text-gray-500">Anda belum di-mapping ke Perusahaan mana pun oleh Admin.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- 🌟 MODAL IDENTITAS ASLI SISWA (READ ONLY) -->
    @if($siswaPribadi)
    <div id="modal-detail-pkl-siswa" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-detail-pkl-siswa')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform sm:max-w-2xl w-full scale-transition border border-gray-100">
                <div class="bg-[#f2f7fb] px-6 pt-6 pb-5 border-b border-blue-100/50">
                    <div class="flex items-center gap-2 mb-1.5">
                        <svg class="w-6 h-6 text-[#143d75]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        <h3 class="text-[20px] font-extrabold text-[#0e305e]">Identitas Asli Siswa</h3>
                    </div>
                    <p class="text-[13px] font-semibold text-blue-600">Data ini diambil langsung dari Buku Induk Siswa. Hanya bisa dilihat.</p>
                </div>
                <div class="px-6 py-6 bg-white">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8">
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Nama Lengkap</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->nama_lengkap }}</span></div>
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">NIS / NISN</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->nis }} / {{ $siswaPribadi->nisn ?? '-' }}</span></div>
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">L/P & Tempat Tanggal Lahir</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->jenis_kelamin ?? '-' }} - {{ $siswaPribadi->tempat_lahir ?? '' }}, {{ $siswaPribadi->tanggal_lahir ?? '' }}</span></div>
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Agama</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->agama ?? '-' }}</span></div>
                        <div class="col-span-1 sm:col-span-2 border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Alamat Lengkap</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->alamat ?? '-' }}</span></div>
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">No. HP Siswa</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->no_hp_siswa ?? '-' }}</span></div>
                        <div class="border-b border-gray-100 pb-2.5"><span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-0.5">Nama Ayah / Ibu</span><span class="block text-[15px] font-medium text-slate-900">{{ $siswaPribadi->nama_ayah ?? '-' }} / {{ $siswaPribadi->nama_ibu ?? '-' }}</span></div>
                    </div>
                </div>
                <div class="bg-white px-6 py-5 flex justify-end">
                    <button type="button" onclick="closeModal('modal-detail-pkl-siswa')" class="inline-flex justify-center rounded-[0.6rem] bg-[#111827] px-6 py-2.5 text-[14px] font-bold text-white hover:bg-black transition-colors">Tutup Modal</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- 🌟 MODAL FORMULIR & IDENTITAS PKL SISWA -->
    @if($pklId)
    <div id="modal-edit-pkl-siswa" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeModal('modal-edit-pkl-siswa')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform sm:max-w-2xl w-full scale-transition border border-gray-100">
                <div class="bg-[#fffbeb] px-6 pt-6 pb-5 border-b border-amber-100/50 flex items-center gap-2">
                    <svg class="w-6 h-6 text-[#92400e]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <h3 class="text-[18px] font-extrabold text-[#92400e]">Formulir & Identitas PKL Siswa</h3>
                </div>

                <form action="/pkl/{{ $pklId }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="px-6 py-6 bg-white space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Ukuran Baju PKL</label>
                                <select name="ukuran_baju" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-200 outline-none transition text-[14px]">
                                    <option value="">-- Pilih Ukuran --</option>
                                    <option value="S" {{ ($pklRecord->ukuran_baju ?? '') == 'S' ? 'selected' : '' }}>S</option>
                                    <option value="M" {{ ($pklRecord->ukuran_baju ?? '') == 'M' ? 'selected' : '' }}>M</option>
                                    <option value="L" {{ ($pklRecord->ukuran_baju ?? '') == 'L' ? 'selected' : '' }}>L</option>
                                    <option value="XL" {{ ($pklRecord->ukuran_baju ?? '') == 'XL' ? 'selected' : '' }}>XL</option>
                                    <option value="XXL" {{ ($pklRecord->ukuran_baju ?? '') == 'XXL' ? 'selected' : '' }}>XXL</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Riwayat Penyakit / Alergi</label>
                                <input type="text" name="riwayat_penyakit" value="{{ $pklRecord->riwayat_penyakit ?? '' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-200 outline-none transition text-[14px]">
                            </div>
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Keinginan Penempatan 1</label>
                                <input type="text" name="penempatan_1" value="{{ $pklRecord->penempatan_1 ?? '' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-200 outline-none transition text-[14px]">
                            </div>
                            <div>
                                <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Keinginan Penempatan 2</label>
                                <input type="text" name="penempatan_2" value="{{ $pklRecord->penempatan_2 ?? '' }}" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-amber-200 outline-none transition text-[14px]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[13px] font-bold text-slate-700 mb-1.5">Pasfoto Berwarna (Max 500KB)</label>
                            <input type="file" name="foto" accept=".jpg, .jpeg, .png" class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[13px] file:font-bold file:bg-[#fffbeb] file:text-[#ea580c] hover:file:bg-[#fef3c7] cursor-pointer border border-gray-200 rounded-xl transition">
                        </div>
                    </div>

                    <div class="bg-[#f8fafc] px-6 py-4 flex flex-col sm:flex-row justify-end gap-3 border-t border-gray-100">
                        <button type="button" onclick="closeModal('modal-edit-pkl-siswa')" class="w-full sm:w-auto inline-flex justify-center rounded-xl border border-gray-200 bg-white px-8 py-2.5 text-[14px] font-bold text-slate-700 hover:bg-gray-50 transition-colors">Batal</button>
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center rounded-xl bg-[#ea580c] px-8 py-2.5 text-[14px] font-bold text-white hover:bg-[#c2410c] transition-colors">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

@else
    <!-- ========================================== -->
    <!-- 🌟 TAMPILAN ADMIN (KODE ASLIMU UTUH) 🌟 -->
    <!-- ========================================== -->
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

    <!-- MAIN CARD ADMIN -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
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
                                <span class="px-3 py-1 bg-blue-50 text-blue-700 font-bold rounded-lg border border-blue-100">{{ $p->pkls_count }} Siswa</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="/pkl/{{ $p->id }}/kelas" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-[13px] font-bold rounded-xl transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Buka Mapping
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-gray-500 font-medium">Belum ada data perusahaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH PERUSAHAAN (Admin) -->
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
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Perusahaan <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_perusahaan" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-200 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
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
@endif

<!-- ========================================== -->
<!-- 🌟 TOAST & NOTIFIKASI ERROR (PENTING!) 🌟 -->
<!-- ========================================== -->
@if(session('success'))
    <div id="toast-success" class="fixed top-4 right-4 z-[100] flex items-center p-4 bg-white rounded-2xl shadow-xl border border-green-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
        <div class="inline-flex items-center justify-center w-10 h-10 text-green-700 bg-green-100 rounded-xl mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></div>
        <p class="text-sm font-bold text-gray-900">{{ session('success') }}</p>
    </div>
@endif

<!-- Trik Menangkap "Penyakit" Laravel: Kalau File Terlalu Besar, Munculkan Ini! -->
@if($errors->any())
    <div id="toast-error" class="fixed top-4 right-4 z-[100] flex items-center p-4 bg-white rounded-2xl shadow-xl border border-red-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
        <div class="inline-flex items-center justify-center w-10 h-10 text-red-600 bg-red-100 rounded-xl mr-3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <div>
            <p class="text-[13px] font-bold text-red-600 uppercase">Gagal Menyimpan!</p>
            <p class="text-sm font-semibold text-gray-900">{{ $errors->first() }}</p>
        </div>
    </div>
@endif

<script>
    function openModal(id) { const modal = document.getElementById(id); if(modal) { modal.classList.remove('hidden'); setTimeout(() => { modal.classList.remove('opacity-0'); }, 10); } }
    function closeModal(id) { const modal = document.getElementById(id); if(modal) { modal.classList.add('opacity-0'); setTimeout(() => { modal.classList.add('hidden'); }, 300); } }
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('toast-success')) {
            setTimeout(() => { document.getElementById('toast-success').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
            setTimeout(() => { document.getElementById('toast-success').classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
        }
        if (document.getElementById('toast-error')) {
            setTimeout(() => { document.getElementById('toast-error').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
            setTimeout(() => { document.getElementById('toast-error').classList.add('translate-x-[150%]', 'opacity-0'); }, 6000); 
        }
    });
</script>
@endsection