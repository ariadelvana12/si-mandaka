@extends('layouts.app')

@section('title', 'Mapping Pembelajaran')

@section('content')

    <!-- ALERT NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <span class="font-bold text-lg">✓</span>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Mapping Pengampu Pembelajaran</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Tentukan guru pengampu untuk setiap mata pelajaran berdasarkan kelas.</p>
    </div>

    <!-- KOTAK PILIH KELAS -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6">
        <form action="{{ route('pembelajaran.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-end gap-4">
            <div class="w-full sm:w-96">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kelas Terlebih Dahulu</label>
                <select name="kelas_id" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm font-bold text-gray-800 focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition cursor-pointer" onchange="this.form.submit()">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($listKelas as $kls)
                        <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                            {{ $kls->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if(!$kelasAktif)
                <div class="pb-2 text-sm text-gray-400 italic">
                    Pilih kelas untuk mulai melakukan mapping mata pelajaran.
                </div>
            @endif
        </form>
    </div>

    <!-- KOTAK MAPPING JIKA KELAS SUDAH DIPILIH -->
    @if($kelasAktif)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
            <div class="p-4 sm:px-6 border-b border-gray-100 bg-indigo-50/50 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-indigo-900">Daftar Mapel Kelas: <span class="text-indigo-600">{{ $kelasAktif->nama_kelas }}</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Pilih guru pada mapel yang diajarkan. Kosongkan jika mapel tidak diajarkan di kelas ini.</p>
                </div>
            </div>

            <form action="{{ route('pembelajaran.store') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" value="{{ $kelasAktif->id }}">
                
                <div class="overflow-x-auto custom-scrollbar w-full">
                    <table class="w-full text-left border-collapse whitespace-nowrap min-w-[700px]">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                                <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                                <th class="py-4 px-4 sm:px-6 font-bold w-32">Kode Mapel</th>
                                <th class="py-4 px-4 sm:px-6 font-bold">Nama Mata Pelajaran</th>
                                <th class="py-4 px-4 sm:px-6 font-bold w-72">Pilih Guru Pengampu</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-gray-100">
                            @foreach($mataPelajarans as $index => $mapel)
                                @php
                                    // Mengecek apakah mapel ini sudah di-mapping ke kelas ini sebelumnya
                                    $pivotData = $kelasAktif->mataPelajarans->where('id', $mapel->id)->first();
                                    $guruIdTerpilih = $pivotData ? $pivotData->pivot->guru_id : '';
                                @endphp
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="py-3 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="py-3 px-4 sm:px-6 font-bold text-gray-900">
                                        <span class="bg-gray-100 px-2 py-1 rounded border border-gray-200 text-xs">{{ $mapel->kode_mapel }}</span>
                                    </td>
                                    <td class="py-3 px-4 sm:px-6 font-semibold text-gray-800">{{ $mapel->nama_mapel }}</td>
                                    <td class="py-3 px-4 sm:px-6">
                                        <!-- DROPDOWN PILIH GURU -->
                                        <select name="guru_mapel[{{ $mapel->id }}]" class="w-full px-3 py-2 bg-gray-50 border {{ $guruIdTerpilih ? 'border-emerald-400 bg-emerald-50' : 'border-gray-300' }} rounded-lg text-sm font-medium focus:bg-white focus:border-indigo-600 outline-none transition cursor-pointer">
                                            <option value="">-- Tidak Diajarkan di Kelas Ini --</option>
                                            @foreach($listGuru as $guru)
                                                <option value="{{ $guru->id }}" {{ $guruIdTerpilih == $guru->id ? 'selected' : '' }}>
                                                    {{ $guru->nama_lengkap ?? $guru->name ?? $guru->nama_guru }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-sm transition">
                        Simpan Mapping Pembelajaran
                    </button>
                </div>
            </form>
        </div>
    @endif

@endsection