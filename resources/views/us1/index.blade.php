@extends('layouts.app')

@section('title', 'Data US-1 (Kelas XII)')

@section('content')
<style>
    .input-modern { width: 100%; padding: 0.625rem 0.875rem; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.875rem; color: #111827; outline: none; transition: all 0.2s ease-in-out; }
    .input-modern:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
    
    /* Animasi Progress Bar mengalir */
    @keyframes progress-flow { 0% { background-position: 1rem 0; } 100% { background-position: 0 0; } }
    .animate-progress { background-image: linear-gradient(45deg, rgba(255,255,255,.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.15) 50%, rgba(255,255,255,.15) 75%, transparent 75%, transparent); background-size: 1rem 1rem; animation: progress-flow 1s linear infinite; }

    /* Animasi Tab */
    .animate-fadeIn { animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
</style>

@php
    // 🌟 DETEKSI ROLE
    $userRoles = auth()->check() && is_array(auth()->user()->role) ? auth()->user()->role : (is_string(auth()->user()->role) ? json_decode(auth()->user()->role, true) : []);
    $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
    
    // 🌟 JIKA BUKAN ADMIN: CARI DATA SISWA YANG SEDANG LOGIN
    $siswaPribadi = null;
    $progressUS1 = 0;
    
    if(!$isAdminOrGuru) {
        $siswaPribadi = \App\Models\Siswa::with('kelas')->where('nis', auth()->user()->email)->orWhere('nama_lengkap', auth()->user()->name)->first();
        
        // 🌟 PERBAIKAN SINKRONISASI SUPER AKURAT: Mengecek 61 Kolom Form
        if($siswaPribadi) {
            $indikatorKelengkapan = [
                // Tab 1: Identitas
                'nama_lengkap', 'nama_panggilan', 'nis', 'nisn', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
                // Tab 2: Keluarga
                'anak_ke', 'status_anak', 'bahasa_sehari_hari',
                // Tab 3: Tempat Tinggal
                'alamat', 'kelurahan', 'kecamatan', 'kabupaten', 'kode_pos', 'no_hp_siswa', 'jarak_sekolah', 'transportasi',
                // Tab 4: Kesehatan
                'golongan_darah', 'riwayat_penyakit', 'tinggi_badan', 'berat_badan',
                // Tab 5: Pendidikan
                'asal_sekolah', 'alamat_sekolah_asal', 'ijazah_sebelumnya',
                // Tab 6: Penerimaan
                'tanggal_diterima', 'diterima_di_kelas', 'jalur_penerimaan',
                // Tab 7: Data Ayah
                'nama_ayah', 'nik_ayah', 'ttl_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'hp_ayah', 'status_ayah', 'alamat_ayah',
                // Tab 8: Data Ibu
                'nama_ibu', 'nik_ibu', 'ttl_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'hp_ibu', 'status_ibu', 'alamat_ibu',
                // Tab 9: Data Wali
                'nama_wali', 'hubungan_wali', 'nik_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'hp_wali', 'alamat_wali',
                // Tab 10: Minat Bakat
                'kesenian', 'olahraga', 'organisasi', 'prestasi'
            ];

            $terisi = 0;
            foreach ($indikatorKelengkapan as $kolom) {
                // Mengecek apakah kolom di database tidak kosong
                if (!empty($siswaPribadi->$kolom)) {
                    $terisi++;
                }
            }
            
            // Hitung Persentase Akurat (Pasti turun drastis karena pembaginya 61)
            $progressUS1 = round(($terisi / count($indikatorKelengkapan)) * 100);
            
            // Simpan progress ke atribut sementara
            $siswaPribadi->progress_us1 = $progressUS1; 
        }
    }
@endphp

@if(!$isAdminOrGuru)
    <!-- ========================================== -->
    <!-- 🌟 TAMPILAN EKSKLUSIF SISWA / SEKRETARIS 🌟 -->
    <!-- ========================================== -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Data Nominasi Ujian (US-1)</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Lengkapi biodata US-1 Anda sebelum divalidasi oleh pihak sekolah.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-[13px] uppercase tracking-wider border-b border-gray-200">
                        <th class="py-4 px-6 font-extrabold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-extrabold">Identitas Siswa</th>
                        <th class="py-4 px-6 font-extrabold text-center">Kelas</th>
                        <th class="py-4 px-6 font-extrabold text-center w-48">Status US-1</th>
                        <th class="py-4 px-6 font-extrabold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @if($siswaPribadi)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="py-4 px-6 text-center font-bold text-gray-900">1</td>
                            <td class="py-4 px-6">
                                <div class="font-extrabold text-gray-900 text-[15px]">{{ $siswaPribadi->nama_lengkap }}</div>
                                <div class="text-[12px] font-semibold text-gray-500 mt-0.5">NISN: {{ $siswaPribadi->nisn ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="font-bold text-slate-700 bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg text-[13px]">
                                    {{ $siswaPribadi->kelas->nama_kelas ?? 'Belum ada kelas' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if($progressUS1 >= 100)
                                    <div class="flex justify-center"><div class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 border border-green-200 px-3 py-1.5 rounded-xl text-[12px] font-extrabold"><svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg> Lengkap 100%</div></div>
                                @elseif($progressUS1 == 0)
                                    <div class="flex justify-center"><div class="inline-flex items-center gap-1.5 bg-gray-50 text-gray-600 border border-gray-200 px-3 py-1.5 rounded-xl text-[12px] font-bold">Belum Diisi</div></div>
                                @else
                                    <div class="w-full max-w-[140px] mx-auto">
                                        <div class="flex justify-between text-[11px] font-bold text-indigo-700 mb-1.5">
                                            <span>Proses</span>
                                            <span>{{ $progressUS1 }}%</span>
                                        </div>
                                        <div class="w-full bg-indigo-100 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-indigo-600 h-2.5 rounded-full animate-progress transition-all duration-500" style="width: {{ $progressUS1 }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <button onclick="openModal('modal-edit-{{ $siswaPribadi->id }}')" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-sm flex items-center gap-2 mx-auto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    Lengkapi
                                </button>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-sm font-bold text-gray-500">Data Siswa tidak ditemukan atau belum terhubung dengan akun Anda.</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- PANGGIL MODAL EDIT KHUSUS UNTUK SISWA PRIBADI -->
    @if($siswaPribadi)
        @php $siswas = collect([$siswaPribadi]); @endphp <!-- Trik agar foreach modal edit di bawah tetap jalan -->
    @else
        @php $siswas = collect([]); @endphp
    @endif

@else
    <!-- ========================================== -->
    <!-- 🌟 TAMPILAN ADMIN (KODE ASLIMU UTUH) 🌟 -->
    <!-- ========================================== -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data US-1</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Daftar otomatis seluruh siswa Kelas XII / 12 Tahun Ajaran Aktif.</p>
        </div>
        
        <!-- BAGIAN KANAN: Tombol Export & Status TA -->
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full lg:w-auto">
            
            <!-- Tombol Export Excel -->
            <a href="/us-1/export/excel" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm transition text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export XLSX
            </a>
            
            <!-- Tombol Export PDF -->
            <a href="/us-1/export/pdf" target="_blank" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm transition text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak PDF
            </a>

            <!-- Badge TA Aktif -->
            <div class="w-full sm:w-auto bg-indigo-50 border border-indigo-100 px-4 py-2 rounded-xl flex items-center justify-center sm:justify-start gap-3 shadow-sm">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500"></span>
                </span>
                <div class="text-xs">
                    <span class="block text-indigo-400 font-semibold mb-0.5 uppercase tracking-wider text-center sm:text-left">TA Aktif</span>
                    <span class="block font-bold text-indigo-700">{{ $ta_aktif ? $ta_aktif->nama_tahun_ajaran : 'Belum Ada' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full mb-6">
        
        <!-- HEADER TABEL & SEARCH -->
        <div class="p-4 sm:px-6 border-b border-gray-100 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form action="/us-1" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS siswa XII..." class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
                <button type="submit" class="hidden"></button> 
            </form>
            <div class="text-sm font-bold text-gray-700 bg-gray-50 px-4 py-2.5 rounded-xl border border-gray-200">
                Total Data: <span class="text-indigo-600">{{ $siswas->total() ?? 0 }} Siswa</span>
            </div>
        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-bold">Identitas Siswa</th>
                        <th class="py-4 px-6 font-bold text-center">Kelas</th>
                        <th class="py-4 px-6 font-bold text-center w-40">Status US-1</th>
                        <th class="py-4 px-6 font-bold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($siswas as $index => $siswa)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-4 px-6 text-center font-medium text-gray-500">{{ $siswas->firstItem() + $index }}</td>
                            <td class="py-4 px-6">
                                <div class="font-bold text-gray-900">{{ $siswa->nama_lengkap }}</div>
                                <div class="text-[12px] text-gray-500">NIS: {{ $siswa->nis }} &bull; {{ $siswa->jenis_kelamin }}</div>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ $siswa->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <!-- LOGIKA PROGRESS BAR -->
                                @if($siswa->progress_us1 == 0)
                                    <div class="text-center"><span class="text-xs text-gray-500 font-medium bg-gray-100 px-2.5 py-1 rounded-md border border-gray-200">Belum Diproses</span></div>
                                @elseif($siswa->progress_us1 == 100)
                                    <div class="text-center"><span class="text-xs text-green-700 font-bold bg-green-100 px-3 py-1.5 rounded-lg border border-green-200">Selesai 100%</span></div>
                                @else
                                    <div class="w-full max-w-[120px] mx-auto">
                                        <div class="flex justify-between text-[11px] font-bold text-indigo-700 mb-1.5">
                                            <span>Proses</span>
                                            <span>{{ $siswa->progress_us1 }}%</span>
                                        </div>
                                        <div class="w-full bg-indigo-100 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-indigo-600 h-2.5 rounded-full animate-progress transition-all duration-500" style="width: {{ $siswa->progress_us1 }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit -->
                                    <button onclick="openModal('modal-edit-{{ $siswa->id }}')" class="px-3 py-1.5 text-indigo-600 font-bold bg-indigo-50 hover:bg-indigo-600 hover:text-white rounded-lg transition text-xs border border-indigo-100" title="Kelola Data Lengkap">
                                        Lengkapi Data
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-500 font-medium">
                                @if(request('search'))
                                    Siswa kelas XII dengan nama/NIS "{{ request('search') }}" tidak ditemukan.
                                @else
                                    Belum ada siswa yang ditempatkan di kelas XII pada Tahun Ajaran Aktif ini.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50/30">
                {{ $siswas->links() }}
            </div>
        @endif
    </div>
@endif

<!-- ==================== LOOPING MODAL EDIT 10 TAB (BERLAKU UNTUK ADMIN MAUPUN SISWA) ==================== -->
@foreach($siswas as $siswa)
    <div id="modal-edit-{{ $siswa->id }}" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $siswa->id }}')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-5xl w-full scale-95 scale-transition flex flex-col max-h-[95vh] sm:max-h-[90vh]">
                
                <!-- HEADER MODAL & PROGRESS -->
                <div class="bg-indigo-50 px-4 pt-5 pb-3 sm:px-6 border-b border-indigo-100 flex justify-between items-center shrink-0">
                    <div>
                        <h3 class="text-xl font-extrabold text-indigo-900">Kelengkapan Data US-1</h3>
                        <p class="text-[13px] text-indigo-700 mt-1">Perbarui biodata lengkap <span class="font-bold">{{ $siswa->nama_lengkap }}</span>.</p>
                    </div>
                    <div class="text-right hidden sm:block">
                        <span class="text-xs font-bold text-indigo-500 uppercase block mb-1">Progress</span>
                        <span class="text-xl font-black text-indigo-700">{{ $siswa->progress_us1 ?? 0 }}%</span>
                    </div>
                </div>

                <form action="/us-1/{{ $siswa->id }}" method="POST" class="flex flex-col overflow-hidden h-full">
                    @csrf
                    @method('PUT')
                    
                    <!-- TAB NAVIGATION EDIT -->
                    <div class="bg-white border-b border-gray-200 overflow-x-auto custom-scrollbar shrink-0 shadow-sm z-10 relative">
                        <nav class="flex px-2 sm:px-4" aria-label="Tabs" id="tabs-edit-{{ $siswa->id }}">
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab1', this)" class="tab-btn text-indigo-600 border-indigo-600 whitespace-nowrap py-3 px-4 border-b-2 font-bold text-sm transition focus:outline-none">I. Identitas Utama</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab2', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">II. Keluarga</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab3', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">III. Tempat Tinggal</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab4', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">IV. Kesehatan</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab5', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">V. Pendidikan</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab6', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VI. Penerimaan</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab7', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VII. Data Ayah</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab8', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VIII. Data Ibu</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab9', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">IX. Data Wali</button>
                            <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab10', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">X. Minat & Bakat</button>
                        </nav>
                    </div>

                    <!-- AREA KONTEN TAB EDIT -->
                    <div id="content-edit-{{ $siswa->id }}" class="px-4 py-5 sm:p-6 overflow-y-auto custom-scrollbar bg-gray-50/50 flex-1">
                        
                        <!-- TAB 1 -->
                        <div id="edit-{{ $siswa->id }}-tab1" class="tab-content block space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">1. Nama Lengkap <span class="text-red-500">*</span></label><input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}" class="input-modern" required></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">2. Nama Panggilan</label><input type="text" name="nama_panggilan" value="{{ $siswa->nama_panggilan ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">3. NIS <span class="text-red-500">*</span></label><input type="text" name="nis" value="{{ $siswa->nis }}" class="input-modern" required></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">4. NISN</label><input type="text" name="nisn" value="{{ $siswa->nisn }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">5. NIK Siswa</label><input type="text" name="nik" value="{{ $siswa->nik ?? '' }}" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">6. Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin" class="input-modern" required><option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option><option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option></select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">7a. Tempat Lahir</label><input type="text" name="tempat_lahir" value="{{ $siswa->tempat_lahir ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">7b. Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir ?? '' }}" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">8. Agama</label>
                                    <select name="agama" class="input-modern">
                                        @php $agamaSiswa = $siswa->agama ?? ''; @endphp
                                        <option value="Islam" {{ $agamaSiswa == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ $agamaSiswa == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ $agamaSiswa == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ $agamaSiswa == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ $agamaSiswa == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ $agamaSiswa == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">9. Kewarganegaraan</label><input type="text" name="kewarganegaraan" value="{{ $siswa->kewarganegaraan ?? 'WNI' }}" class="input-modern"></div>
                            </div>
                        </div>

                        <!-- TAB 2 -->
                        <div id="edit-{{ $siswa->id }}-tab2" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">10. Anak Ke-</label><input type="text" name="anak_ke" value="{{ $siswa->anak_ke ?? '' }}" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">11. Status Anak</label>
                                    <select name="status_anak" class="input-modern">
                                        @php $statusAnak = $siswa->status_anak ?? ''; @endphp
                                        <option value="Kandung" {{ $statusAnak == 'Kandung' ? 'selected' : '' }}>Anak Kandung</option><option value="Tiri" {{ $statusAnak == 'Tiri' ? 'selected' : '' }}>Anak Tiri</option><option value="Angkat" {{ $statusAnak == 'Angkat' ? 'selected' : '' }}>Anak Angkat</option><option value="Yatim" {{ $statusAnak == 'Yatim' ? 'selected' : '' }}>Yatim</option><option value="Piatu" {{ $statusAnak == 'Piatu' ? 'selected' : '' }}>Piatu</option><option value="Yatim Piatu" {{ $statusAnak == 'Yatim Piatu' ? 'selected' : '' }}>Yatim Piatu</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">12. Bahasa Sehari-hari</label><input type="text" name="bahasa_sehari_hari" value="{{ $siswa->bahasa_sehari_hari ?? '' }}" class="input-modern"></div>
                            </div>
                        </div>

                        <!-- TAB 3 -->
                        <div id="edit-{{ $siswa->id }}-tab3" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">13. Alamat Lengkap</label><textarea name="alamat" rows="2" class="input-modern">{{ $siswa->alamat ?? '' }}</textarea></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">14. Kelurahan / Desa</label><input type="text" name="kelurahan" value="{{ $siswa->kelurahan ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">15. Kecamatan</label><input type="text" name="kecamatan" value="{{ $siswa->kecamatan ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">16. Kabupaten / Kota</label><input type="text" name="kabupaten" value="{{ $siswa->kabupaten ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">17. Kode Pos</label><input type="number" name="kode_pos" value="{{ $siswa->kode_pos ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">18. No. Telepon / HP Siswa</label><input type="text" name="no_hp_siswa" value="{{ $siswa->no_hp_siswa ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">19. Jarak ke Sekolah</label><input type="text" name="jarak_sekolah" value="{{ $siswa->jarak_sekolah ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">20. Transportasi</label><input type="text" name="transportasi" value="{{ $siswa->transportasi ?? '' }}" class="input-modern"></div>
                            </div>
                        </div>

                        <!-- TAB 4 -->
                        <div id="edit-{{ $siswa->id }}-tab4" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">21. Golongan Darah</label>
                                    <select name="golongan_darah" class="input-modern">
                                        @php $golDarah = $siswa->golongan_darah ?? ''; @endphp
                                        <option value="-" {{ $golDarah == '-' ? 'selected' : '' }}>Tidak Tahu</option><option value="A" {{ $golDarah == 'A' ? 'selected' : '' }}>A</option><option value="B" {{ $golDarah == 'B' ? 'selected' : '' }}>B</option><option value="AB" {{ $golDarah == 'AB' ? 'selected' : '' }}>AB</option><option value="O" {{ $golDarah == 'O' ? 'selected' : '' }}>O</option>
                                    </select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">22. Penyakit / Pantangan</label><input type="text" name="riwayat_penyakit" value="{{ $siswa->riwayat_penyakit ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">23. Tinggi Badan (cm)</label><input type="number" name="tinggi_badan" value="{{ $siswa->tinggi_badan ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">24. Berat Badan (kg)</label><input type="number" name="berat_badan" value="{{ $siswa->berat_badan ?? '' }}" class="input-modern"></div>
                            </div>
                        </div>

                        <!-- TAB 5 -->
                        <div id="edit-{{ $siswa->id }}-tab5" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">25. Asal Sekolah</label><input type="text" name="asal_sekolah" value="{{ $siswa->asal_sekolah ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">26. Alamat Sekolah Asal</label><textarea name="alamat_sekolah_asal" rows="2" class="input-modern">{{ $siswa->alamat_sekolah_asal ?? '' }}</textarea></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">27. Tanggal & Nomor Ijazah</label><input type="text" name="ijazah_sebelumnya" value="{{ $siswa->ijazah_sebelumnya ?? '' }}" class="input-modern"></div>
                            </div>
                        </div>

                        <!-- TAB 6 -->
                        <div id="edit-{{ $siswa->id }}-tab6" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">28. Tanggal Diterima</label><input type="date" name="tanggal_diterima" value="{{ $siswa->tanggal_diterima ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">29. Diterima di Kelas</label><input type="text" name="diterima_di_kelas" value="{{ $siswa->diterima_di_kelas ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">30. Jalur Penerimaan</label>
                                    <select name="jalur_penerimaan" class="input-modern">
                                        @php $jalur = $siswa->jalur_penerimaan ?? ''; @endphp
                                        <option value="Zonasi" {{ $jalur == 'Zonasi' ? 'selected' : '' }}>Zonasi</option><option value="Prestasi" {{ $jalur == 'Prestasi' ? 'selected' : '' }}>Prestasi</option><option value="Afirmasi" {{ $jalur == 'Afirmasi' ? 'selected' : '' }}>Afirmasi</option><option value="Perpindahan" {{ $jalur == 'Perpindahan' ? 'selected' : '' }}>Perpindahan Tugas</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 7 -->
                        <div id="edit-{{ $siswa->id }}-tab7" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">31. Nama Ayah</label><input type="text" name="nama_ayah" value="{{ $siswa->nama_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">32. NIK Ayah</label><input type="text" name="nik_ayah" value="{{ $siswa->nik_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">33. TTL Ayah</label><input type="text" name="ttl_ayah" value="{{ $siswa->ttl_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">34. Pendidikan</label><input type="text" name="pendidikan_ayah" value="{{ $siswa->pendidikan_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">35. Pekerjaan</label><input type="text" name="pekerjaan_ayah" value="{{ $siswa->pekerjaan_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">36. Penghasilan</label><input type="text" name="penghasilan_ayah" value="{{ $siswa->penghasilan_ayah ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">38. HP Ayah</label><input type="text" name="hp_ayah" value="{{ $siswa->hp_ayah ?? '' }}" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">39. Status</label>
                                    <select name="status_ayah" class="input-modern"><option value="Hidup" {{ ($siswa->status_ayah ?? '') == 'Hidup' ? 'selected' : '' }}>Masih Hidup</option><option value="Meninggal" {{ ($siswa->status_ayah ?? '') == 'Meninggal' ? 'selected' : '' }}>Meninggal Dunia</option></select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">37. Alamat Ayah</label><textarea name="alamat_ayah" rows="2" class="input-modern">{{ $siswa->alamat_ayah ?? '' }}</textarea></div>
                            </div>
                        </div>

                        <!-- TAB 8 -->
                        <div id="edit-{{ $siswa->id }}-tab8" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">40. Nama Ibu</label><input type="text" name="nama_ibu" value="{{ $siswa->nama_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">41. NIK Ibu</label><input type="text" name="nik_ibu" value="{{ $siswa->nik_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">42. TTL Ibu</label><input type="text" name="ttl_ibu" value="{{ $siswa->ttl_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">43. Pendidikan</label><input type="text" name="pendidikan_ibu" value="{{ $siswa->pendidikan_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">44. Pekerjaan</label><input type="text" name="pekerjaan_ibu" value="{{ $siswa->pekerjaan_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">45. Penghasilan</label><input type="text" name="penghasilan_ibu" value="{{ $siswa->penghasilan_ibu ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">47. HP Ibu</label><input type="text" name="hp_ibu" value="{{ $siswa->hp_ibu ?? '' }}" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">48. Status</label>
                                    <select name="status_ibu" class="input-modern"><option value="Hidup" {{ ($siswa->status_ibu ?? '') == 'Hidup' ? 'selected' : '' }}>Masih Hidup</option><option value="Meninggal" {{ ($siswa->status_ibu ?? '') == 'Meninggal' ? 'selected' : '' }}>Meninggal Dunia</option></select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">46. Alamat Ibu</label><textarea name="alamat_ibu" rows="2" class="input-modern">{{ $siswa->alamat_ibu ?? '' }}</textarea></div>
                            </div>
                        </div>

                        <!-- TAB 9 -->
                        <div id="edit-{{ $siswa->id }}-tab9" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">49. Nama Wali</label><input type="text" name="nama_wali" value="{{ $siswa->nama_wali ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">50. Hubungan</label><input type="text" name="hubungan_wali" value="{{ $siswa->hubungan_wali ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">51. NIK Wali</label><input type="text" name="nik_wali" value="{{ $siswa->nik_wali ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">52. Pendidikan</label><input type="text" name="pendidikan_wali" value="{{ $siswa->pendidikan_wali ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">53. Pekerjaan</label><input type="text" name="pekerjaan_wali" value="{{ $siswa->pekerjaan_wali ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">54. Penghasilan</label><input type="text" name="penghasilan_wali" value="{{ $siswa->penghasilan_wali ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">56. HP Wali</label><input type="text" name="hp_wali" value="{{ $siswa->hp_wali ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">55. Alamat Wali</label><textarea name="alamat_wali" rows="2" class="input-modern">{{ $siswa->alamat_wali ?? '' }}</textarea></div>
                            </div>
                        </div>

                        <!-- TAB 10 -->
                        <div id="edit-{{ $siswa->id }}-tab10" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">57. Kesenian</label><input type="text" name="kesenian" value="{{ $siswa->kesenian ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">58. Olahraga</label><input type="text" name="olahraga" value="{{ $siswa->olahraga ?? '' }}" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">59. Organisasi / Ekskul</label><input type="text" name="organisasi" value="{{ $siswa->organisasi ?? '' }}" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">60. Prestasi</label><textarea name="prestasi" rows="3" class="input-modern">{{ $siswa->prestasi ?? '' }}</textarea></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-5 py-3 sm:py-2.5 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition sm:w-auto sm:text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Simpan & Sinkronisasi
                        </button>
                        <button type="button" onclick="closeModal('modal-edit-{{ $siswa->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 sm:py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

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
    
    // FUNGSI SWITCH TAB KHUSUS US-1
    function switchTab(modalPrefix, targetTab, btnElement) {
        const contentArea = document.getElementById('content-' + modalPrefix);
        const tabsNav = document.getElementById('tabs-' + modalPrefix);
        
        const allContents = contentArea.querySelectorAll('.tab-content');
        allContents.forEach(content => content.classList.add('hidden'));
        
        const allBtns = tabsNav.querySelectorAll('.tab-btn');
        allBtns.forEach(btn => {
            btn.classList.remove('text-indigo-600', 'border-indigo-600');
            btn.classList.add('text-gray-500', 'border-transparent');
        });

        document.getElementById(modalPrefix + '-' + targetTab).classList.remove('hidden');
        
        btnElement.classList.remove('text-gray-500', 'border-transparent');
        btnElement.classList.add('text-indigo-600', 'border-indigo-600');
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('toast-success')) {
            setTimeout(() => { document.getElementById('toast-success').classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
            setTimeout(() => { document.getElementById('toast-success').classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
        }
    });
</script>
@endsection