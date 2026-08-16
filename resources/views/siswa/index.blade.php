@extends('layouts.app')

@section('title', 'Data Siswa')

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
    
    /* Efek ketika kotak diklik (Focus) */
    .input-modern:focus {
        border-color: #16a34a; /* Warna Hijau */
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
    }

    /* Warna teks petunjuk (Placeholder) */
    .input-modern::placeholder {
        color: #9ca3af;
    }

    /* Animasi Tab */
    .animate-fadeIn {
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Siswa</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola biodata siswa, edit data, dan lengkapi berkas.</p>
        </div>
        
        <!-- 🌟 PROTEKSI: Tombol Tambah & Import Hanya Muncul Untuk Admin/Guru -->
        @if($isAdminOrGuru)
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
            <button onclick="openModal('modal-import')" class="w-full sm:w-auto justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Import Excel</span>
            </button>
            <button onclick="openModal('modal-tambah')" class="w-full sm:w-auto justify-center bg-maarif-600 hover:bg-maarif-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>Tambah Siswa</span>
            </button>
        </div>
        @endif
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <!-- Toolbar (Search Form) -->
        <div class="p-4 sm:px-6 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-center bg-white">
            <form action="/siswa" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <!-- Area Tabel (Responsive) -->
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">NIS / NISN</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Nama Lengkap</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">L/P</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($siswas as $index => $siswa)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-3.5 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $siswas->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="font-bold text-gray-900">{{ $siswa->nis }}</div>
                                <div class="text-[12px] text-gray-500 font-medium">{{ $siswa->nisn ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 sm:px-6 font-semibold text-gray-700">{{ $siswa->nama_lengkap }}</td>
                            <td class="py-3.5 px-4 sm:px-6">
                                @if($siswa->jenis_kelamin == 'L')
                                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md text-xs font-bold border border-blue-200">Laki-laki</span>
                                @else
                                    <span class="px-2.5 py-1 bg-pink-50 text-pink-700 rounded-md text-xs font-bold border border-pink-200">Perempuan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Geotag Lokasi (Warna Teal/Tosca) -->
                                    <button onclick="openModal('modal-lokasi-{{ $siswa->id }}')" class="p-2 sm:p-1.5 text-teal-600 bg-teal-50 hover:bg-teal-100 rounded-lg sm:rounded-md transition" title="Lacak Lokasi Rumah">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    </button>
                                    <!-- Tombol Upload Berkas (Warna Kuning/Orange) -->
                                    <button onclick="openModal('modal-berkas-{{ $siswa->id }}')" class="p-2 sm:p-1.5 text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg sm:rounded-md transition" title="Upload Berkas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    </button>
                                    <!-- Tombol Edit Siswa -->
                                    <button onclick="openModal('modal-edit-{{ $siswa->id }}')" class="p-2 sm:p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg sm:rounded-md transition" title="Edit Siswa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    
                                    <!-- 🌟 PROTEKSI: Tombol Hapus Hanya Muncul Untuk Admin/Guru -->
                                    @if($isAdminOrGuru)
                                    <button onclick="openModal('modal-hapus-{{ $siswa->id }}')" class="p-2 sm:p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg sm:rounded-md transition" title="Hapus Siswa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== KUMPULAN SEMUA MODAL PER SISWA ==================== -->

                        <!-- MODAL EDIT (SUPER LENGKAP & RESPONSIVE TABS) -->
                        <div id="modal-edit-{{ $siswa->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $siswa->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-4xl w-full scale-95 scale-transition flex flex-col max-h-[95vh] sm:max-h-[90vh]">
                                    
                                    <div class="bg-white px-4 pt-5 pb-3 sm:px-6 border-b border-gray-100 shrink-0">
                                        <h3 class="text-xl font-extrabold text-gray-900">Edit Data Lengkap Siswa</h3>
                                        <p class="text-[13px] text-gray-500 mt-1">Perbarui biodata <span class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</span>.</p>
                                    </div>

                                    <form action="/siswa/{{ $siswa->id }}" method="POST" class="flex flex-col overflow-hidden h-full">
                                        @csrf
                                        @method('PUT')
                                        
                                        <!-- TAB NAVIGATION EDIT -->
                                        <div class="bg-gray-50/50 border-b border-gray-200 overflow-x-auto custom-scrollbar shrink-0">
                                            <nav class="flex px-2 sm:px-4" aria-label="Tabs" id="tabs-edit-{{ $siswa->id }}">
                                                <button type="button" onclick="switchTab('edit-{{ $siswa->id }}', 'tab1', this)" class="tab-btn text-maarif-600 border-maarif-600 whitespace-nowrap py-3 px-4 border-b-2 font-bold text-sm transition focus:outline-none">I. Identitas Utama</button>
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
                                        <div id="content-edit-{{ $siswa->id }}" class="px-4 py-5 sm:p-6 overflow-y-auto custom-scrollbar bg-gray-50/30 flex-1">
                                            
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

                                            <div id="edit-{{ $siswa->id }}-tab5" class="tab-content hidden space-y-4 animate-fadeIn">
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">25. Asal Sekolah</label><input type="text" name="asal_sekolah" value="{{ $siswa->asal_sekolah ?? '' }}" class="input-modern"></div>
                                                    <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">26. Alamat Sekolah Asal</label><textarea name="alamat_sekolah_asal" rows="2" class="input-modern">{{ $siswa->alamat_sekolah_asal ?? '' }}</textarea></div>
                                                    <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">27. Tanggal & Nomor Ijazah</label><input type="text" name="ijazah_sebelumnya" value="{{ $siswa->ijazah_sebelumnya ?? '' }}" class="input-modern"></div>
                                                </div>
                                            </div>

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
                                            <button type="submit" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-5 py-3 sm:py-2.5 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Perbarui Data
                                            </button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $siswa->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 sm:py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- 🌟 PROTEKSI MODAL HAPUS -->
                        @if($isAdminOrGuru)
                        <div id="modal-hapus-{{ $siswa->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $siswa->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start flex-col sm:flex-row items-center sm:items-start text-center sm:text-left">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div class="sm:ml-4">
                                                <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Data Siswa</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">Yakin ingin menghapus <strong>{{ $siswa->nama_lengkap }} ({{ $siswa->nis }})</strong>?</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="/siswa/{{ $siswa->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus Siswa</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $siswa->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- MODAL UPLOAD BERKAS -->
                        <div id="modal-berkas-{{ $siswa->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-berkas-{{ $siswa->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                                    
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                                        <h3 class="text-xl font-extrabold text-gray-900">Arsip Berkas Digital</h3>
                                        <p class="text-[13px] text-gray-500 mt-1">Upload berkas pendukung milik <span class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</span> (Max 500KB, Format: PDF/JPG/JPEG).</p>
                                    </div>

                                    <form action="/siswa/{{ $siswa->id }}/berkas" method="POST" enctype="multipart/form-data" onsubmit="startLoading(this)" class="flex flex-col overflow-hidden h-full">
                                        @csrf
                                        <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar flex-1 bg-gray-50/50">
                                            @php
                                                $berkasList = [
                                                    ['name' => 'berkas_kk', 'label' => 'Kartu Keluarga (KK)', 'val' => $siswa->berkas_kk],
                                                    ['name' => 'berkas_akta', 'label' => 'Akta Kelahiran', 'val' => $siswa->berkas_akta],
                                                    ['name' => 'berkas_ijazah_sd', 'label' => 'Ijazah SD', 'val' => $siswa->berkas_ijazah_sd],
                                                    ['name' => 'berkas_ijazah_smp', 'label' => 'Ijazah SMP', 'val' => $siswa->berkas_ijazah_smp],
                                                    ['name' => 'berkas_pasfoto', 'label' => 'Pasfoto', 'val' => $siswa->berkas_pasfoto],
                                                ];
                                            @endphp

                                            @foreach($berkasList as $berkas)
                                                <div class="p-4 bg-white border border-gray-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition hover:border-amber-300">
                                                    <div>
                                                        <label class="block text-sm font-bold text-gray-800 mb-1">{{ $berkas['label'] }}</label>
                                                        @if($berkas['val'])
                                                            <a href="{{ asset('storage/' . $berkas['val']) }}" target="_blank" class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-green-600 hover:text-green-700 bg-green-50 px-2.5 py-1 rounded-md border border-green-200">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Berkas Tersedia (Lihat)
                                                            </a>
                                                        @else
                                                            <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-red-500 bg-red-50 px-2.5 py-1 rounded-md border border-red-100">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg> Belum Ada Berkas
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="sm:w-64">
                                                        <input type="file" name="{{ $berkas['name'] }}" accept=".pdf, .jpg, .jpeg" class="block w-full text-xs text-gray-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 transition cursor-pointer border border-gray-200 rounded-lg">
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-3 sm:py-2.5 bg-amber-600 text-base font-bold text-white hover:bg-amber-700 transition sm:w-auto sm:text-sm shadow-sm">
                                                Upload & Simpan Berkas
                                            </button>
                                            <button type="button" onclick="closeModal('modal-berkas-{{ $siswa->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 sm:py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL GEOTAG LOKASI (GPS SHARELOC) -->
                        <div id="modal-lokasi-{{ $siswa->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-lokasi-{{ $siswa->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition flex flex-col">
                                    
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                                        <div class="flex items-center gap-4">
                                            <div class="flex-shrink-0 w-12 h-12 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center border border-teal-200">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-extrabold text-gray-900">Geotag Lokasi GPS</h3>
                                                <p class="text-[13px] text-gray-500 mt-0.5">Titik koordinat <span class="font-bold text-gray-800">{{ $siswa->nama_lengkap }}</span></p>
                                            </div>
                                        </div>
                                    </div>

                                    <form action="/siswa/{{ $siswa->id }}/geotag" method="POST" class="flex flex-col h-full">
                                        @csrf
                                        <div class="px-4 py-5 sm:p-6 bg-gray-50/50 flex-1">
                                            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-4">
                                                <div class="flex justify-between items-center mb-3">
                                                    <span class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Data Titik Koordinat:</span>
                                                    @if($siswa->latitude && $siswa->longitude)
                                                        <span class="px-2 py-1 bg-green-100 text-green-700 text-[10px] font-bold rounded-md">Tersimpan</span>
                                                    @else
                                                        <span class="px-2 py-1 bg-red-100 text-red-600 text-[10px] font-bold rounded-md">Belum Ada</span>
                                                    @endif
                                                </div>
                                                
                                                <div class="grid grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Latitude</label>
                                                        <input type="text" id="lat-{{ $siswa->id }}" name="latitude" value="{{ $siswa->latitude }}" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700 outline-none placeholder-gray-400" placeholder="Belum dilacak">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1">Longitude</label>
                                                        <input type="text" id="lng-{{ $siswa->id }}" name="longitude" value="{{ $siswa->longitude }}" readonly class="w-full px-3 py-2 bg-gray-100 border border-gray-200 rounded-lg text-sm text-gray-700 outline-none placeholder-gray-400" placeholder="Belum dilacak">
                                                    </div>
                                                </div>
                                            </div>

                                            <button type="button" onclick="getGPSLocation('{{ $siswa->id }}', this)" class="w-full flex items-center justify-center gap-2 bg-gray-800 hover:bg-gray-900 text-white font-bold py-3 px-4 rounded-xl shadow-md transition group mb-3">
                                                <svg class="w-5 h-5 group-hover:animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <span class="btn-text">Tentukan Lokasi Saya Saat Ini</span>
                                            </button>

                                            @if($siswa->latitude && $siswa->longitude)
                                                <a href="https://www.google.com/maps/search/?api=1&query={{ $siswa->latitude }},{{ $siswa->longitude }}" target="_blank" class="w-full flex items-center justify-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                                    Buka Titik di Google Maps
                                                </a>
                                            @endif
                                        </div>

                                        <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent px-5 py-2.5 bg-teal-600 text-base font-bold text-white hover:bg-teal-700 transition sm:w-auto sm:text-sm">Simpan Titik GPS</button>
                                            <button type="button" onclick="closeModal('modal-lokasi-{{ $siswa->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500 font-medium text-sm">
                                Belum ada data siswa di Tahun Ajaran ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($siswas->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
                {{ $siswas->links() }}
            </div>
        @endif
    </div>

    <!-- 🌟 PROTEKSI MODAL TAMBAH & IMPORT -->
    @if($isAdminOrGuru)
    <!-- ==================== MODAL TAMBAH DATA (SUPER LENGKAP & RESPONSIVE TABS) ==================== -->
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-4xl w-full scale-95 scale-transition flex flex-col max-h-[95vh] sm:max-h-[90vh]">
                
                <div class="bg-white px-4 pt-5 pb-3 sm:px-6 border-b border-gray-100 shrink-0">
                    <h3 class="text-xl font-extrabold text-gray-900">Tambah Data Lengkap Siswa</h3>
                    <p class="text-[13px] text-gray-500 mt-1">Lengkapi form Buku Induk Siswa di bawah ini sesuai tab kategori.</p>
                </div>

                <form action="/siswa" method="POST" class="flex flex-col overflow-hidden h-full">
                    @csrf
                    
                    <div class="bg-gray-50/50 border-b border-gray-200 overflow-x-auto custom-scrollbar shrink-0">
                        <nav class="flex px-2 sm:px-4" aria-label="Tabs" id="tabs-tambah">
                            <button type="button" onclick="switchTab('tambah', 'tab1', this)" class="tab-btn text-maarif-600 border-maarif-600 whitespace-nowrap py-3 px-4 border-b-2 font-bold text-sm transition focus:outline-none">I. Identitas Utama</button>
                            <button type="button" onclick="switchTab('tambah', 'tab2', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">II. Keluarga</button>
                            <button type="button" onclick="switchTab('tambah', 'tab3', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">III. Tempat Tinggal</button>
                            <button type="button" onclick="switchTab('tambah', 'tab4', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">IV. Kesehatan</button>
                            <button type="button" onclick="switchTab('tambah', 'tab5', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">V. Pendidikan</button>
                            <button type="button" onclick="switchTab('tambah', 'tab6', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VI. Penerimaan</button>
                            <button type="button" onclick="switchTab('tambah', 'tab7', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VII. Data Ayah</button>
                            <button type="button" onclick="switchTab('tambah', 'tab8', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">VIII. Data Ibu</button>
                            <button type="button" onclick="switchTab('tambah', 'tab9', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">IX. Data Wali</button>
                            <button type="button" onclick="switchTab('tambah', 'tab10', this)" class="tab-btn text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-3 px-4 border-b-2 font-semibold text-sm transition focus:outline-none">X. Minat & Bakat</button>
                        </nav>
                    </div>

                    <div id="content-tambah" class="px-4 py-5 sm:p-6 overflow-y-auto custom-scrollbar bg-gray-50/30 flex-1">
                        
                        <div id="tambah-tab1" class="tab-content block space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">1. Nama Lengkap <span class="text-red-500">*</span></label><input type="text" name="nama_lengkap" class="input-modern" required></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">2. Nama Panggilan</label><input type="text" name="nama_panggilan" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">3. NIS <span class="text-red-500">*</span></label><input type="text" name="nis" class="input-modern" required></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">4. NISN</label><input type="text" name="nisn" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">5. NIK Siswa</label><input type="text" name="nik" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">6. Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin" class="input-modern" required><option value="" disabled selected>-- Pilih --</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">7a. Tempat Lahir</label><input type="text" name="tempat_lahir" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">7b. Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">8. Agama</label>
                                    <select name="agama" class="input-modern"><option value="Islam">Islam</option><option value="Kristen">Kristen</option><option value="Katolik">Katolik</option><option value="Hindu">Hindu</option><option value="Buddha">Buddha</option><option value="Konghucu">Konghucu</option></select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">9. Kewarganegaraan</label><input type="text" name="kewarganegaraan" value="WNI" class="input-modern"></div>
                            </div>
                        </div>

                        <div id="tambah-tab2" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">10. Anak Ke-</label><input type="text" name="anak_ke" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">11. Status Anak</label>
                                    <select name="status_anak" class="input-modern"><option value="Kandung">Anak Kandung</option><option value="Tiri">Anak Tiri</option><option value="Angkat">Anak Angkat</option><option value="Yatim">Yatim</option><option value="Piatu">Piatu</option><option value="Yatim Piatu">Yatim Piatu</option></select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">12. Bahasa Sehari-hari</label><input type="text" name="bahasa_sehari_hari" class="input-modern"></div>
                            </div>
                        </div>

                        <div id="tambah-tab3" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">13. Alamat Lengkap</label><textarea name="alamat" rows="2" class="input-modern"></textarea></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">14. Kelurahan / Desa</label><input type="text" name="kelurahan" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">15. Kecamatan</label><input type="text" name="kecamatan" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">16. Kabupaten / Kota</label><input type="text" name="kabupaten" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">17. Kode Pos</label><input type="number" name="kode_pos" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">18. No. Telepon / HP Siswa</label><input type="text" name="no_hp_siswa" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">19. Jarak ke Sekolah</label><input type="text" name="jarak_sekolah" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">20. Transportasi</label><input type="text" name="transportasi" class="input-modern"></div>
                            </div>
                        </div>

                        <div id="tambah-tab4" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">21. Golongan Darah</label>
                                    <select name="golongan_darah" class="input-modern"><option value="-">Tidak Tahu</option><option value="A">A</option><option value="B">B</option><option value="AB">AB</option><option value="O">O</option></select>
                                </div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">22. Penyakit / Pantangan</label><input type="text" name="riwayat_penyakit" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">23. Tinggi Badan (cm)</label><input type="number" name="tinggi_badan" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">24. Berat Badan (kg)</label><input type="number" name="berat_badan" class="input-modern"></div>
                            </div>
                        </div>

                        <div id="tambah-tab5" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">25. Asal Sekolah</label><input type="text" name="asal_sekolah" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">26. Alamat Sekolah Asal</label><textarea name="alamat_sekolah_asal" rows="2" class="input-modern"></textarea></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">27. Tanggal & Nomor Ijazah</label><input type="text" name="ijazah_sebelumnya" class="input-modern"></div>
                            </div>
                        </div>

                        <div id="tambah-tab6" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">28. Tanggal Diterima</label><input type="date" name="tanggal_diterima" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">29. Diterima di Kelas</label><input type="text" name="diterima_di_kelas" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">30. Jalur Penerimaan</label>
                                    <select name="jalur_penerimaan" class="input-modern"><option value="Zonasi">Zonasi</option><option value="Prestasi">Prestasi</option><option value="Afirmasi">Afirmasi</option><option value="Perpindahan">Perpindahan Tugas</option></select>
                                </div>
                            </div>
                        </div>

                        <div id="tambah-tab7" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">31. Nama Lengkap Ayah</label><input type="text" name="nama_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">32. NIK Ayah</label><input type="text" name="nik_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">33. TTL Ayah</label><input type="text" name="ttl_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">34. Pendidikan Terakhir</label><input type="text" name="pendidikan_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">35. Pekerjaan</label><input type="text" name="pekerjaan_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">36. Penghasilan Per Bulan</label><input type="text" name="penghasilan_ayah" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">38. Nomor HP Ayah</label><input type="text" name="hp_ayah" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">39. Status Ayah</label>
                                    <select name="status_ayah" class="input-modern"><option value="Hidup">Masih Hidup</option><option value="Meninggal">Meninggal Dunia</option></select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">37. Alamat Lengkap Ayah</label><textarea name="alamat_ayah" rows="2" class="input-modern"></textarea></div>
                            </div>
                        </div>

                        <div id="tambah-tab8" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">40. Nama Lengkap Ibu</label><input type="text" name="nama_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">41. NIK Ibu</label><input type="text" name="nik_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">42. TTL Ibu</label><input type="text" name="ttl_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">43. Pendidikan Terakhir</label><input type="text" name="pendidikan_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">44. Pekerjaan</label><input type="text" name="pekerjaan_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">45. Penghasilan Per Bulan</label><input type="text" name="penghasilan_ibu" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">47. Nomor HP Ibu</label><input type="text" name="hp_ibu" class="input-modern"></div>
                                <div>
                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">48. Status Ibu</label>
                                    <select name="status_ibu" class="input-modern"><option value="Hidup">Masih Hidup</option><option value="Meninggal">Meninggal Dunia</option></select>
                                </div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">46. Alamat Lengkap Ibu</label><textarea name="alamat_ibu" rows="2" class="input-modern"></textarea></div>
                            </div>
                        </div>

                        <div id="tambah-tab9" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2 p-3 bg-blue-50 border border-blue-100 rounded-xl text-[12px] text-blue-700 font-medium">Kosongkan bagian ini jika siswa langsung diasuh oleh Orang Tua Kandung.</div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">49. Nama Lengkap Wali</label><input type="text" name="nama_wali" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">50. Hubungan dengan Siswa</label><input type="text" name="hubungan_wali" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">51. NIK Wali</label><input type="text" name="nik_wali" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">52. Pendidikan Terakhir</label><input type="text" name="pendidikan_wali" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">53. Pekerjaan</label><input type="text" name="pekerjaan_wali" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">54. Penghasilan Wali</label><input type="text" name="penghasilan_wali" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">56. Nomor HP Wali</label><input type="text" name="hp_wali" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">55. Alamat Lengkap Wali</label><textarea name="alamat_wali" rows="2" class="input-modern"></textarea></div>
                            </div>
                        </div>

                        <div id="tambah-tab10" class="tab-content hidden space-y-4 animate-fadeIn">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">57. Bidang Kesenian</label><input type="text" name="kesenian" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">58. Bidang Olahraga</label><input type="text" name="olahraga" class="input-modern"></div>
                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">59. Organisasi / Ekskul</label><input type="text" name="organisasi" class="input-modern"></div>
                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">60. Prestasi yang Pernah Diraih</label><textarea name="prestasi" rows="3" class="input-modern"></textarea></div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-5 py-3 sm:py-2.5 bg-maarif-600 text-base font-bold text-white hover:bg-maarif-700 transition sm:w-auto sm:text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Simpan Buku Induk
                        </button>
                        <button type="button" onclick="closeModal('modal-tambah')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-3 sm:py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL IMPORT EXCEL ==================== -->
    <div id="modal-import" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-import')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Import Data via Excel</h3>
                    <p class="text-sm text-gray-500 mt-1">Unggah file .xlsx atau .csv untuk menambahkan banyak data sekaligus.</p>
                </div>
                <form action="/siswa/import" method="POST" enctype="multipart/form-data" onsubmit="startLoading(this)" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 sm:p-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative overflow-hidden group">
                            <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-green-500 mb-2 sm:mb-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="text-[13px] sm:text-sm font-semibold text-gray-700">Klik untuk mengunggah file</p>
                            <p id="file-name" class="text-[11px] sm:text-xs text-gray-500 mt-2">Format: XLSX, CSV (Max: 2MB)</p>
                            <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx, .csv" required onchange="updateFileName(this)">
                        </div>
                        <div class="text-[13px] sm:text-sm text-blue-700 bg-blue-50 p-3 rounded-lg flex items-center gap-2 border border-blue-100 mt-4">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <a href="/siswa/template" class="font-bold hover:underline">Unduh Template Excel (.xlsx)</a>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" id="btn-import" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-4 py-2.5 sm:py-2 bg-green-600 text-base font-bold text-white hover:bg-green-700 transition sm:w-auto sm:text-sm">
                            <svg id="spinner-import" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span id="text-import">Proses Import</span>
                        </button>
                        <button type="button" onclick="closeModal('modal-import')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- ==================== TOAST NOTIFICATION (MODERN & RESPONSIVE) ==================== -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 left-4 right-4 sm:left-auto sm:top-6 sm:right-6 z-[100] flex items-center w-auto sm:w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 text-maarif-700 bg-maarif-100 rounded-xl">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="ml-3 sm:ml-4 mr-2 flex-1">
                <h4 class="text-[13px] sm:text-sm font-extrabold text-gray-900">Berhasil!</h4>
                <p class="text-[12px] sm:text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="closeToast('toast-success')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div id="toast-error" class="fixed top-4 left-4 right-4 sm:left-auto sm:top-6 sm:right-6 z-[100] flex items-center w-auto sm:w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 text-red-600 bg-red-100 rounded-xl">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-3 sm:ml-4 mr-2 flex-1">
                <h4 class="text-[13px] sm:text-sm font-extrabold text-gray-900">Oops, Gagal!</h4>
                <p class="text-[12px] sm:text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ $errors->first() }}</p>
            </div>
            <button type="button" onclick="closeToast('toast-error')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    <!-- Script Logika UI -->
    <script>
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files && input.files.length > 0) {
                fileNameDisplay.innerHTML = `<span class="text-green-600 font-bold bg-green-50 px-2 py-1 rounded-md">📄 ${input.files[0].name}</span>`;
            } else {
                fileNameDisplay.textContent = "Format: XLSX, CSV (Max: 2MB)";
            }
        }

        function startLoading(form) {
            const btn = document.getElementById('btn-import');
            const spinner = document.getElementById('spinner-import');
            const text = document.getElementById('text-import');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            spinner.classList.remove('hidden');
            text.textContent = 'Mengimpor...';
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const toastSuccess = document.getElementById('toast-success');
            const toastError = document.getElementById('toast-error');

            if (toastSuccess) {
                setTimeout(() => { toastSuccess.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { closeToast('toast-success'); }, 4000); 
            }
            if (toastError) {
                setTimeout(() => { toastError.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { closeToast('toast-error'); }, 5000);
            }
        });

        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.add('translate-x-[150%]', 'opacity-0'); 
                setTimeout(() => { toast.remove(); }, 500);
            }
        }
        
        function switchTab(modalPrefix, targetTab, btnElement) {
            const contentArea = document.getElementById('content-' + modalPrefix);
            const tabsNav = document.getElementById('tabs-' + modalPrefix);
            
            const allContents = contentArea.querySelectorAll('.tab-content');
            allContents.forEach(content => content.classList.add('hidden'));
            
            const allBtns = tabsNav.querySelectorAll('.tab-btn');
            allBtns.forEach(btn => {
                btn.classList.remove('text-maarif-600', 'border-maarif-600');
                btn.classList.add('text-gray-500', 'border-transparent');
            });

            document.getElementById(modalPrefix + '-' + targetTab).classList.remove('hidden');
            
            btnElement.classList.remove('text-gray-500', 'border-transparent');
            btnElement.classList.add('text-maarif-600', 'border-maarif-600');
        }
        
        function getGPSLocation(siswaId, btn) {
            const latInput = document.getElementById('lat-' + siswaId);
            const lngInput = document.getElementById('lng-' + siswaId);
            const btnText = btn.querySelector('.btn-text');

            const originalText = btnText.innerText;
            btnText.innerText = "Mencari Satelit GPS...";
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    latInput.value = position.coords.latitude;
                    lngInput.value = position.coords.longitude;
                    
                    latInput.classList.replace('bg-gray-100', 'bg-green-100');
                    lngInput.classList.replace('bg-gray-100', 'bg-green-100');
                    
                    btnText.innerText = "Titik Ditemukan!";
                    
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.classList.remove('opacity-75', 'cursor-not-allowed');
                        btnText.innerText = originalText;
                    }, 2000);

                }, function(error) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-75', 'cursor-not-allowed');
                    btnText.innerText = originalText;
                    
                    let errorMsg = "Terjadi kesalahan.";
                    if (error.code == error.PERMISSION_DENIED) errorMsg = "Tolong izinkan akses lokasi (GPS) pada browser/HP Anda.";
                    else if (error.code == error.POSITION_UNAVAILABLE) errorMsg = "Sinyal GPS tidak ditemukan.";
                    else if (error.code == error.TIMEOUT) errorMsg = "Waktu pencarian GPS habis.";
                    
                    Swal.fire({ icon: 'error', title: 'GPS Gagal', text: errorMsg });
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                });
            } else {
                Swal.fire({ icon: 'error', title: 'Oops', text: 'Browser/Perangkat Anda tidak mendukung fitur GPS.' });
                btn.disabled = false;
                btnText.innerText = originalText;
            }
        }
    </script>
@endsection