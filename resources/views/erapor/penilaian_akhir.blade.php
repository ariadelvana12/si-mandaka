@extends('layouts.erapor')

@section('title', 'Penilaian Akhir')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Menu Penilaian Akhir</h1>
    <p class="text-sm text-gray-500 mt-1">Input nilai angka, dan biarkan sistem merangkai deskripsi capaian rapor secara otomatis.</p>
</div>

<!-- 🌟 NOTIFIKASI SUKSES -->
@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- Tabel Data Utama -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-12">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Results :</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-maarif-500 outline-none">
                <option>10</option>
            </select>
        </div>
        <div class="relative">
            <input type="text" placeholder="Search..." class="border border-gray-200 rounded-lg text-sm pl-9 pr-4 py-1.5 focus:ring-maarif-500 outline-none w-64">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-500 text-[11px] uppercase tracking-wider border-b border-gray-200">
                    <th class="px-5 py-4 font-bold w-12 text-center">#</th>
                    <th class="px-5 py-4 font-bold flex-1">Mapel & Kelas</th>
                    <th class="px-5 py-4 font-bold w-48 text-center">Progress Penilaian</th>
                    <th class="px-3 py-4 font-bold w-32 text-center">Set KKTP</th>
                    <th class="px-3 py-4 font-bold w-32 text-center">Input Nilai</th>
                    <th class="px-3 py-4 font-bold w-32 text-center">Capaian Kompetensi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php $no = 1; @endphp
                @foreach($mapels as $mapel)
                    @foreach($mapel->kelas as $kelas)
                        @php 
                            $data_siswa = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas->id)->get();
                            $nilai_kelas = $nilai_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas->id)->values();
                            
                            $total_siswa = $data_siswa->count();
                            $dinilai = $nilai_kelas->whereNotNull('nilai_akhir')->count();
                            $persen = $total_siswa > 0 ? round(($dinilai / $total_siswa) * 100) : 0;
                            
                            $kumpulan_tp = $tujuan_list->where('mata_pelajaran_id', $mapel->id)->where('kelas_id', $kelas->id)->pluck('deskripsi')->implode(', ');
                            if(empty($kumpulan_tp)) { $kumpulan_tp = "materi pembelajaran yang telah diajarkan"; }
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-5 py-4 text-sm text-gray-500 text-center font-medium">{{ $no++ }}</td>
                            <td class="px-5 py-4">
                                <div class="text-sm text-gray-900 font-bold">{{ $mapel->nama_mapel ?? 'Tanpa Nama' }}</div>
                                <div class="text-xs text-gray-500 mt-0.5 uppercase">{{ $kelas->nama_kelas }}</div>
                            </td>
                            
                            <td class="px-5 py-4">
                                <div class="flex justify-between text-[11px] font-bold mb-1 {{ $persen == 100 ? 'text-maarif-600' : 'text-gray-500' }}">
                                    <span>{{ $dinilai }} dari {{ $total_siswa }} Siswa</span>
                                    <span>{{ $persen }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="{{ $persen == 100 ? 'bg-maarif-500' : 'bg-indigo-400' }} h-1.5 rounded-full transition-all duration-1000" style="width: {{ $persen }}%"></div>
                                </div>
                            </td>
                            
                            <td class="px-3 py-4 text-center">
                                <button onclick="bukaModal('modal-kktp')" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-gray-50 text-gray-700 border border-gray-200 rounded-full text-xs font-bold hover:bg-gray-100 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    KKTP
                                </button>
                            </td>

                            <td class="px-3 py-4 text-center">
                                <button onclick='bukaModalNilai("{{ $mapel->id }}", "{{ $kelas->id }}", "{{ $mapel->nama_mapel }}", "{{ $kelas->nama_kelas }}", @json($data_siswa), @json($nilai_kelas))' class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-maarif-50 text-maarif-700 border border-maarif-200 rounded-full text-xs font-bold hover:bg-maarif-600 hover:text-white transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Nilai
                                </button>
                            </td>

                            <td class="px-3 py-4 text-center">
                                <button onclick='bukaModalCapaian("{{ $mapel->nama_mapel }}", "{{ $kelas->nama_kelas }}", @json($data_siswa), @json($nilai_kelas), `{{ $kumpulan_tp }}`)' class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-bold hover:bg-blue-600 hover:text-white transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    Capaian
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL 1: SETTING KKTP (SIMPLIFIED & UPDATED TEXT) -->
<!-- ========================================== -->
<div id="modal-kktp" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden transform scale-95 transition-transform" id="content-kktp">
        <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-base font-bold text-gray-900">Pengaturan KKTP</h3>
            <button onclick="tutupModal('modal-kktp')" class="text-gray-400 hover:text-red-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <div class="p-6">
            <label class="block text-sm font-extrabold text-gray-800 mb-2">Batas Minimal KKTP</label>
            <input type="number" id="kktp-minimal" value="75" class="w-full border border-gray-300 rounded-lg p-3 text-lg font-black text-center focus:ring-2 focus:ring-maarif-500 focus:border-maarif-500 outline-none text-gray-700">
            <div class="mt-4 bg-blue-50 p-3 rounded-lg border border-blue-100">
                <p class="text-[11px] text-blue-700 leading-relaxed font-medium">
                    <b class="text-blue-800">Sistem Cerdas:</b> Jika nilai <b>di bawah</b> batas KKTP = Kurang. Jika <b>pas/sama</b> dengan batas KKTP = Cukup. Jika <b>di atas</b> batas KKTP = Baik.
                </p>
            </div>
        </div>
        <div class="px-5 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button onclick="tutupModal('modal-kktp')" class="px-5 py-2.5 bg-maarif-600 text-white rounded-lg text-sm font-bold hover:bg-maarif-700 transition-colors w-full text-center">Simpan KKTP</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL 2: INPUT NILAI -->
<!-- ========================================== -->
<div id="modal-nilai" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] transform scale-95 transition-transform" id="content-nilai">
        <form action="{{ route('erapor.simpan_nilai') }}" method="POST" class="flex flex-col h-full overflow-hidden">
            @csrf
            <input type="hidden" name="mapel_id" id="form-mapel-id">
            <input type="hidden" name="kelas_id" id="form-kelas-id">

            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Input Nilai Akhir</h3>
                    <p class="text-xs font-medium text-gray-500 mt-0.5" id="title-modal-nilai">Mata Pelajaran - Kelas</p>
                </div>
                <button type="button" onclick="tutupModal('modal-nilai')" class="text-gray-400 hover:text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            
            <div class="flex-1 overflow-y-auto p-0">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 bg-white shadow-sm">
                        <tr class="text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                            <th class="px-6 py-3 font-bold w-12 text-center">No</th>
                            <th class="px-6 py-3 font-bold flex-1">Nama Siswa</th>
                            <th class="px-6 py-3 font-bold w-32 text-center">Nilai Angka</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100" id="tbody-nilai">
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
                <button type="submit" class="px-6 py-2 bg-maarif-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-maarif-700 transition-colors">Simpan Sementara</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 MODAL 3: AUTO-WRITE CAPAIAN KOMPETENSI -->
<!-- ========================================== -->
<div id="modal-capaian" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center transition-opacity">
    <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[85vh] transform scale-95 transition-transform" id="content-capaian">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <div>
                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                    Capaian Kompetensi 
                    <span class="text-[10px] bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full uppercase tracking-wider font-extrabold flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> Auto Generated
                    </span>
                </h3>
                <p class="text-xs font-medium text-gray-500 mt-0.5" id="title-modal-capaian">Mata Pelajaran - Kelas</p>
            </div>
            <button onclick="tutupModal('modal-capaian')" class="text-gray-400 hover:text-red-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <div class="flex-1 overflow-y-auto p-0">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 bg-white shadow-sm z-10">
                    <tr class="text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                        <th class="px-5 py-3 font-bold w-10 text-center">No</th>
                        <th class="px-5 py-3 font-bold w-48">Nama Siswa</th>
                        <th class="px-3 py-3 font-bold w-20 text-center">Nilai</th>
                        <th class="px-5 py-3 font-bold flex-1">Deskripsi Rapor (Otomatis)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="tbody-capaian">
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">Simpan Final & Cetak ke Rapor</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- 🌟 JAVASCRIPT: LOGIKA DINAMIS & AUTO-WRITE -->
<!-- ========================================== -->
<script>
    function bukaModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.classList.remove('hidden');
        setTimeout(() => { modal.firstElementChild.classList.remove('scale-95'); }, 10);
    }
    function tutupModal(idModal) {
        const modal = document.getElementById(idModal);
        modal.firstElementChild.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }

    function bukaModalNilai(mapelId, kelasId, mapelNama, kelasNama, dataSiswa, nilaiKelas) {
        document.getElementById('form-mapel-id').value = mapelId;
        document.getElementById('form-kelas-id').value = kelasId;
        document.getElementById('title-modal-nilai').innerText = mapelNama + " — " + kelasNama;
        
        const tbody = document.getElementById('tbody-nilai');
        tbody.innerHTML = '';

        if (dataSiswa.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 font-medium">Belum ada data siswa di kelas ini.</td></tr>';
        } else {
            dataSiswa.forEach((siswa, index) => {
                let nama = siswa.nama_lengkap || siswa.nama || 'Siswa Tanpa Nama';
                let dbNilai = nilaiKelas.find(n => n.siswa_id === siswa.id);
                let val = (dbNilai && dbNilai.nilai_akhir !== null) ? dbNilai.nilai_akhir : '';

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-center text-gray-500">${index + 1}</td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-800 uppercase">${nama}</td>
                        <td class="px-6 py-4 flex justify-center">
                            <input type="number" name="nilai_angka[${siswa.id}]" value="${val}" placeholder="0" class="w-16 text-center border border-gray-300 rounded-lg p-1.5 focus:ring-2 focus:ring-maarif-500 focus:border-maarif-500 outline-none font-bold text-gray-700 transition-all">
                        </td>
                    </tr>
                `;
            });
        }
        bukaModal('modal-nilai');
    }

    function bukaModalCapaian(mapelNama, kelasNama, dataSiswa, nilaiKelas, kumpulanTp) {
        document.getElementById('title-modal-capaian').innerText = mapelNama + " — " + kelasNama;
        
        // 🌟 LOGIKA AUTO-CALCULATE KKTP TERBARU (KURANG, CUKUP, BAIK)
        let kktpMinimal = parseInt(document.getElementById('kktp-minimal').value) || 75;

        const tbody = document.getElementById('tbody-capaian');
        tbody.innerHTML = '';

        if (dataSiswa.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 font-medium">Belum ada data siswa di kelas ini.</td></tr>';
        } else {
            dataSiswa.forEach((siswa, index) => {
                let nama = siswa.nama_lengkap || siswa.nama || 'Siswa Tanpa Nama';
                
                let dbNilai = nilaiKelas.find(n => n.siswa_id === siswa.id);
                let nilai = (dbNilai && dbNilai.nilai_akhir !== null) ? parseInt(dbNilai.nilai_akhir) : 0;

                let narasi = "";
                let warnaTeks = "";

                if (nilai === 0) {
                    narasi = "Belum ada nilai yang diinput.";
                    warnaTeks = "text-gray-500 bg-gray-50";
                } else if (nilai < kktpMinimal) {
                    // KURANG (< KKM)
                    narasi = "Menunjukkan penguasaan yang kurang dalam " + kumpulanTp + ". Perlu pendampingan lebih lanjut.";
                    warnaTeks = "text-red-700 bg-red-50 border-red-200";
                } else if (nilai === kktpMinimal) {
                    // CUKUP (Pas = KKM)
                    narasi = "Menunjukkan penguasaan yang cukup dalam " + kumpulanTp + ".";
                    warnaTeks = "text-amber-700 bg-amber-50 border-amber-200";
                } else {
                    // BAIK (> KKM)
                    narasi = "Menunjukkan penguasaan yang baik dalam " + kumpulanTp + ".";
                    warnaTeks = "text-emerald-700 bg-emerald-50 border-emerald-200";
                }

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 text-sm text-center text-gray-500">${index + 1}</td>
                        <td class="px-5 py-4 text-sm font-bold text-gray-800 uppercase">${nama}</td>
                        <td class="px-3 py-4 text-center">
                            <span class="inline-block px-3 py-1 ${nilai > 0 ? 'bg-maarif-100 text-maarif-700 border-maarif-200' : 'bg-gray-100 text-gray-500'} border rounded-lg font-black">${nilai}</span>
                        </td>
                        <td class="px-5 py-4">
                            <textarea class="w-full text-sm border rounded-xl p-3 outline-none resize-none h-20 transition-all focus:ring-2 focus:ring-blue-400 ${warnaTeks}">${narasi}</textarea>
                        </td>
                    </tr>
                `;
            });
        }
        bukaModal('modal-capaian');
    }
</script>
@endsection