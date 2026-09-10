@extends('layouts.erapor')
@section('title', 'Mapping Anggota Ekskul')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('erapor.ekstrakurikuler') }}" class="inline-flex items-center gap-1 text-sm font-bold text-gray-500 hover:text-maarif-700 mb-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Anggota: {{ $ekskul->nama_ekskul }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Pilih siswa yang tergabung di dalam kegiatan ekstrakurikuler ini.</p>
        </div>
    </div>

    <!-- Ambil Daftar Kelas Unik untuk Dropdown Filter -->
    @php
        $kelasList = [];
        foreach($siswas as $s) {
            $nama_kelas = $s->kelas->nama_kelas ?? 'Tanpa Kelas';
            if(!in_array($nama_kelas, $kelasList)) {
                $kelasList[] = $nama_kelas;
            }
        }
        sort($kelasList);
    @endphp

    <form action="{{ route('erapor.ekstrakurikuler.mapping.store', $ekskul->id) }}" method="POST">
        @csrf
        <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden mb-6">
            
            <!-- HEADER & TOMBOL SIMPAN -->
            <div class="p-5 bg-maarif-50 border-b border-maarif-100 flex flex-col sm:flex-row items-center justify-between sticky top-0 z-20 gap-4">
                <span class="font-bold text-maarif-800 text-lg">Daftar Siswa Tersedia</span>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white text-sm font-bold rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Pemetaan
                </button>
            </div>
            
            <!-- 🌟 TOOLBAR (SEARCH, FILTER, SELECT ALL) 🌟 -->
            <div class="p-4 bg-gray-50 border-b border-gray-200 flex flex-col lg:flex-row gap-4 justify-between items-center relative z-10">
                <div class="flex flex-col sm:flex-row w-full lg:w-auto gap-3">
                    <!-- Search Input -->
                    <div class="relative w-full sm:w-64">
                        <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" id="searchInput" onkeyup="filterData()" placeholder="Cari nama atau NIS..." class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none transition-shadow bg-white">
                    </div>
                    <!-- Dropdown Filter Kelas -->
                    <select id="classFilter" onchange="filterData()" class="w-full sm:w-48 px-4 py-2 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none bg-white cursor-pointer appearance-none text-gray-700 font-medium">
                        <option value="all">Semua Kelas</option>
                        @foreach($kelasList as $kls)
                            <option value="{{ $kls }}">{{ $kls }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- 🌟 Master Select All (Hanya Menceklis yang tampil di layar) -->
                <label class="w-full lg:w-auto flex items-center justify-center gap-2 cursor-pointer bg-white px-4 py-2 border border-gray-300 rounded-xl hover:bg-gray-100 transition-colors shadow-sm select-none">
                    <input type="checkbox" id="masterSelectAll" onchange="toggleMasterSelect(this)" class="w-4 h-4 text-maarif-600 rounded border-gray-400 focus:ring-maarif-500 cursor-pointer">
                    <span class="text-sm font-bold text-gray-700">Pilih Semua (Sesuai Filter)</span>
                </label>
            </div>
            
            <!-- DAFTAR SISWA GROUPING -->
            <div class="p-6 grid grid-cols-1 gap-6 max-h-[600px] overflow-y-auto custom-scrollbar bg-gray-50/50">
                @php $currentKelas = null; @endphp
                @foreach($siswas as $siswa)
                    @php $namaKelas = $siswa->kelas->nama_kelas ?? 'Tanpa Kelas'; @endphp
                    
                    <!-- PEMBUKA GROUP KELAS -->
                    @if($currentKelas != $namaKelas)
                        @if($currentKelas != null) </div></div> @endif <!-- Penutup kelas sebelumnya -->
                        
                        <div class="kelas-container bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm" data-kelas="{{ $namaKelas }}">
                            
                            <!-- Header Kelas & Bulk Select Per Kelas -->
                            <div class="bg-gray-100 px-5 py-3 border-b border-gray-200 flex items-center justify-between">
                                <div class="font-extrabold text-gray-800 uppercase text-xs tracking-wider flex items-center gap-2">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    Kelas: {{ $namaKelas }}
                                </div>
                                <label class="flex items-center gap-2 cursor-pointer hover:text-maarif-700 transition-colors select-none">
                                    <input type="checkbox" onchange="toggleSelectClass(this, '{{ $namaKelas }}')" class="w-4 h-4 text-maarif-600 rounded border-gray-400 focus:ring-maarif-500 cursor-pointer">
                                    <span class="text-xs font-bold">Pilih Semua di Kelas Ini</span>
                                </label>
                            </div>

                            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @php $currentKelas = $namaKelas; @endphp
                    @endif
                    
                    <!-- KOTAK SISWA -->
                    @php $isChecked = in_array($siswa->id, $anggota_ids); @endphp
                    <label class="student-item flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-colors shadow-sm {{ $isChecked ? 'bg-maarif-50 border-maarif-300 ring-1 ring-maarif-200' : 'bg-white border-gray-200 hover:bg-gray-50 hover:border-gray-300' }}" 
                           data-nama="{{ strtolower($siswa->nama_lengkap ?? $siswa->nama) }}" 
                           data-nis="{{ strtolower($siswa->nis ?? '') }}">
                        
                        <input type="checkbox" name="siswa_ids[]" value="{{ $siswa->id }}" 
                               class="student-checkbox w-5 h-5 text-maarif-600 rounded border-gray-400 focus:ring-maarif-500 cursor-pointer shrink-0" 
                               onchange="updateUI(this)" {{ $isChecked ? 'checked' : '' }}>
                        
                        <div class="overflow-hidden">
                            <p class="font-bold text-sm text-gray-900 truncate">{{ $siswa->nama_lengkap ?? $siswa->nama }}</p>
                            <p class="text-[11px] font-medium text-gray-500 mt-0.5">NIS: {{ $siswa->nis ?? '-' }}</p>
                        </div>
                    </label>

                @endforeach
                @if($currentKelas != null) </div></div> @endif <!-- Penutup iterasi terakhir -->
            </div>
        </div>
    </form>

    <!-- ============================================================== -->
    <!-- 🌟 JAVASCRIPT: FILTER, SEARCH & BULK SELECT REALTIME 🌟 -->
    <!-- ============================================================== -->
    <script>
        // FUNGSI 1: Pencarian (Search) & Filter Kelas
        function filterData() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let selectedKelas = document.getElementById('classFilter').value;
            let containers = document.querySelectorAll('.kelas-container');

            containers.forEach(container => {
                let containerKelas = container.getAttribute('data-kelas');
                let matchKelas = (selectedKelas === 'all' || selectedKelas === containerKelas);
                let hasVisibleStudent = false;

                // Cek setiap siswa di dalam kontainer kelas ini
                let students = container.querySelectorAll('.student-item');
                students.forEach(student => {
                    let nama = student.getAttribute('data-nama');
                    let nis = student.getAttribute('data-nis');
                    let matchSearch = nama.includes(search) || nis.includes(search);

                    if (matchKelas && matchSearch) {
                        student.style.display = 'flex'; // Munculkan siswa
                        hasVisibleStudent = true;
                    } else {
                        student.style.display = 'none'; // Sembunyikan siswa
                    }
                });

                // Jika di dalam kelas tersebut tidak ada siswa yang cocok, sembunyikan seluruh kontainer kelasnya
                container.style.display = hasVisibleStudent ? 'block' : 'none';
            });
        }

        // FUNGSI 2: Pewarnaan Kotak Hijau Otomatis Saat Diceklis
        function updateUI(checkbox) {
            let label = checkbox.closest('.student-item');
            if (checkbox.checked) {
                label.classList.add('bg-maarif-50', 'border-maarif-300', 'ring-1', 'ring-maarif-200');
                label.classList.remove('bg-white', 'border-gray-200', 'hover:bg-gray-50', 'hover:border-gray-300');
            } else {
                label.classList.remove('bg-maarif-50', 'border-maarif-300', 'ring-1', 'ring-maarif-200');
                label.classList.add('bg-white', 'border-gray-200', 'hover:bg-gray-50', 'hover:border-gray-300');
            }
        }

        // FUNGSI 3: Bulk Select Per Kelas (Pilih Semua di Kelas Ini)
        function toggleSelectClass(headerCheckbox, kelasName) {
            let container = document.querySelector(`.kelas-container[data-kelas="${kelasName}"]`);
            
            // Hanya menceklis siswa yang sedang "tampil" (tidak tersembunyi karena search)
            let students = container.querySelectorAll('.student-item');
            students.forEach(student => {
                if (student.style.display !== 'none') {
                    let checkbox = student.querySelector('.student-checkbox');
                    checkbox.checked = headerCheckbox.checked;
                    updateUI(checkbox); // Update warnanya
                }
            });
        }

        // FUNGSI 4: Master Select All (Pilih Semua Sesuai Filter & Search Saat Ini)
        function toggleMasterSelect(masterCheckbox) {
            let allStudents = document.querySelectorAll('.student-item');
            allStudents.forEach(student => {
                // Hanya memproses siswa yang sedang "tampil" di layar
                if (student.style.display !== 'none') {
                    let checkbox = student.querySelector('.student-checkbox');
                    checkbox.checked = masterCheckbox.checked;
                    updateUI(checkbox); // Update warnanya
                }
            });
        }
    </script>
@endsection