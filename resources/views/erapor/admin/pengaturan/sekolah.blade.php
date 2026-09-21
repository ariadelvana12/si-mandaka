@extends('layouts.erapor')
@section('title', 'Pengaturan Profil Sekolah')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan & Cover E-Rapor</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Kelola identitas sekolah, desain halaman sampul Rapor, dan Titi Mangsa (Tanggal Cetak).</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TOMBOL NAVIGASI TAB -->
    <div class="flex space-x-2 mb-6 border-b border-gray-200">
        <button type="button" onclick="switchTab('profil')" id="btn-profil" class="px-6 py-3 text-sm font-bold border-b-2 border-maarif-700 text-maarif-700 transition-colors">
            Profil Sekolah & Kontak
        </button>
        <button type="button" onclick="switchTab('cover')" id="btn-cover" class="px-6 py-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors">
            Pengaturan Cover (Sampul)
        </button>
    </div>

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <!-- PENTING: Tambahkan enctype untuk upload file -->
        <form action="{{ route('erapor.admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            
            <!-- ============================== -->
            <!-- TAB 1: PROFIL SEKOLAH (LAMA)   -->
            <!-- ============================== -->
            <div id="tab-profil" class="block">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- (KOLOM KIRI: Identitas & Kontak) -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">Identitas Utama</h3>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" value="{{ $sekolah->nama_sekolah ?? '' }}" required class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">NPSN</label>
                            <input type="text" name="npsn" value="{{ $sekolah->npsn ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">NIS / NSS / NDS</label>
                            <input type="text" name="nss" value="{{ $sekolah->nss ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                        
                        <h3 class="font-bold text-gray-900 border-b pb-2 mt-8 mb-4">Kontak & Digital</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Telepon</label>
                                <input type="text" name="telepon" value="{{ $sekolah->telepon ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Kode Pos</label>
                                <input type="text" name="kode_pos" value="{{ $sekolah->kode_pos ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Website</label>
                            <input type="text" name="website" value="{{ $sekolah->website ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Email</label>
                            <input type="email" name="email" value="{{ $sekolah->email ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                    </div>

                    <!-- (KOLOM KANAN: Alamat & Pengesahan) -->
                    <div class="space-y-4">
                        <h3 class="font-bold text-gray-900 border-b pb-2 mb-4">Alamat Lengkap</h3>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Alamat Jalan</label>
                            <textarea name="alamat" rows="2" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">{{ $sekolah->alamat ?? '' }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Desa/Kelurahan</label>
                                <input type="text" name="desa" value="{{ $sekolah->desa ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Kecamatan</label>
                                <input type="text" name="kecamatan" value="{{ $sekolah->kecamatan ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Kota/Kabupaten</label>
                                <input type="text" name="kabupaten" value="{{ $sekolah->kabupaten ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Provinsi</label>
                                <input type="text" name="provinsi" value="{{ $sekolah->provinsi ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            </div>
                        </div>

                        <h3 class="font-bold text-gray-900 border-b pb-2 mt-8 mb-4">Pengesahan (Untuk Cetak)</h3>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Nama Kepala Sekolah</label>
                            <input type="text" name="nama_kepsek" value="{{ $sekolah->nama_kepsek ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">NIP Kepala Sekolah</label>
                            <input type="text" name="nip_kepsek" value="{{ $sekolah->nip_kepsek ?? '' }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                        </div>
                    </div>
                </div>

                <!-- ============================== -->
                <!-- 🌟 BLOK BARU: TITI MANGSA RAPOR -->
                <!-- ============================== -->
                <div class="mt-10 p-6 bg-slate-50 border border-slate-200 rounded-xl">
                    <h3 class="font-bold text-gray-900 border-b border-slate-300 pb-2 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Titi Mangsa Cetak Rapor (Tanggal Pembagian)
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Tempat Cetak (Kota/Kab)</label>
                            <input type="text" name="tempat_cetak" value="{{ $sekolah->tempat_cetak ?? 'Cicalengka' }}" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all" placeholder="Contoh: Cicalengka">
                            <p class="text-[10px] text-gray-400 mt-1">Akan tampil di atas tanda tangan Wali Kelas (Misal: <b>Cicalengka</b>, 20 Desember 2026).</p>
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold text-gray-500 uppercase tracking-wider mb-1">Tanggal Cetak</label>
                            <input type="date" name="tanggal_cetak" value="{{ $sekolah->tanggal_cetak ?? '' }}" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                            <p class="text-[10px] text-gray-400 mt-1">Biarkan kosong jika ingin otomatis memakai <b>tanggal hari ini</b> saat dicetak.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================== -->
            <!-- TAB 2: COVER RAPOR (BARU)      -->
            <!-- ============================== -->
            <div id="tab-cover" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Kolom Kiri: Atas & Judul -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4">1. Logo Atas (Kop/Dinas)</h3>
                            @if(!empty($sekolah->logo_atas))
                                <div class="mb-3 p-3 bg-white rounded-xl border inline-block">
                                    <img src="{{ asset($sekolah->logo_atas) }}" class="h-20 object-contain mb-3">
                                    <!-- 🌟 TAMBAHAN: Tombol Hapus Logo Atas -->
                                    <div class="flex items-center gap-2 border-t pt-2">
                                        <input type="checkbox" name="hapus_logo_atas" id="hapus_logo_atas" value="1" class="w-4 h-4 text-red-600 rounded cursor-pointer">
                                        <label for="hapus_logo_atas" class="text-xs text-red-600 font-bold cursor-pointer hover:text-red-700">Hapus Logo Ini</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="logo_atas" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-maarif-50 file:text-maarif-700 hover:file:bg-maarif-100">
                            <p class="text-[10px] text-gray-400 mt-2">*Biarkan kosong jika tidak ingin mengubah logo saat ini. (Maks 2MB).</p>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4">2. Teks Judul Cover</h3>
                            <textarea name="teks_judul_cover" rows="3" placeholder="RAPOR&#10;SEKOLAH MENENGAH KEJURUAN&#10;( SMK )" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm outline-none">{{ $sekolah->teks_judul_cover ?? "RAPOR\nSEKOLAH MENENGAH KEJURUAN\n( SMK )" }}</textarea>
                            <p class="text-[10px] text-gray-400 mt-1">*Tekan Enter untuk membuat teks menjadi baris baru ke bawah.</p>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Tengah & Bawah -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4">3. Logo Tengah (Sekolah/Yayasan)</h3>
                            @if(!empty($sekolah->logo_tengah))
                                <div class="mb-3 p-3 bg-white rounded-xl border inline-block">
                                    <img src="{{ asset($sekolah->logo_tengah) }}" class="h-20 object-contain mb-3">
                                    <!-- 🌟 TAMBAHAN: Tombol Hapus Logo Tengah -->
                                    <div class="flex items-center gap-2 border-t pt-2">
                                        <input type="checkbox" name="hapus_logo_tengah" id="hapus_logo_tengah" value="1" class="w-4 h-4 text-red-600 rounded cursor-pointer">
                                        <label for="hapus_logo_tengah" class="text-xs text-red-600 font-bold cursor-pointer hover:text-red-700">Hapus Logo Ini</label>
                                    </div>
                                </div>
                            @endif
                            <input type="file" name="logo_tengah" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-maarif-50 file:text-maarif-700 hover:file:bg-maarif-100">
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4">4. Teks Footer Bawah (Kementerian)</h3>
                            <textarea name="kementerian_teks" rows="3" placeholder="KEMENTERIAN PENDIDIKAN, KEBUDAYAAN...&#10;REPUBLIK INDONESIA" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm outline-none">{{ $sekolah->kementerian_teks ?? "KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,\nRISET DAN TEKNOLOGI\nREPUBLIK INDONESIA" }}</textarea>
                        </div>
                        <!-- Tambahkan ini di bawah kotak 4. Teks Footer Bawah -->
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <h3 class="font-bold text-gray-900 border-b border-gray-300 pb-2 mb-4">5. Teks Judul Dalam Rapor</h3>
                            <!-- Ubah input menjadi textarea agar bisa di-Enter -->
                            <textarea name="teks_judul_rapor" rows="2" class="w-full px-4 py-2 bg-white border border-gray-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-center">{{ $sekolah->teks_judul_rapor ?? 'LAPORAN HASIL BELAJAR' }}</textarea>
                            <p class="text-[10px] text-gray-400 mt-1">*Tekan <b>Enter</b> untuk memotong kalimat agar turun ke baris bawah.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="px-6 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Script Sederhana untuk Ganti Tab -->
    <script>
        function switchTab(tabName) {
            // Sembunyikan semua konten
            document.getElementById('tab-profil').classList.add('hidden');
            document.getElementById('tab-profil').classList.remove('block');
            document.getElementById('tab-cover').classList.add('hidden');
            document.getElementById('tab-cover').classList.remove('block');

            // Reset gaya tombol
            document.getElementById('btn-profil').className = "px-6 py-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors";
            document.getElementById('btn-cover').className = "px-6 py-3 text-sm font-bold border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors";

            // Aktifkan tab yang dipilih
            document.getElementById('tab-' + tabName).classList.remove('hidden');
            document.getElementById('tab-' + tabName).classList.add('block');
            document.getElementById('btn-' + tabName).className = "px-6 py-3 text-sm font-bold border-b-2 border-maarif-700 text-maarif-700 transition-colors";
        }
    </script>
@endsection