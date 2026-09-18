@extends('layouts.erapor')

@section('title', 'Data Ekstrakurikuler')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Data Ekstrakurikuler</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola ekstrakurikuler yang Anda bina.</p>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Tampilkan</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-blue-500 outline-none">
                <option>10</option>
            </select>
            <span class="text-sm text-gray-600 font-medium">data</span>
        </div>
        <div class="relative">
            <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-1.5 focus:ring-blue-500 outline-none w-64">
        </div>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-700 text-sm tracking-wider border-b border-gray-200">
                <th class="px-6 py-4 font-extrabold w-16 text-center">No.</th>
                <th class="px-6 py-4 font-extrabold flex-1">Nama Ekstrakurikuler</th>
                <th class="px-6 py-4 font-extrabold w-64">Pembina</th>
                <th class="px-6 py-4 font-extrabold w-40 text-center">Jumlah Anggota</th>
                <th class="px-6 py-4 font-extrabold w-32 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($ekskul_list as $index => $ekskul)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                <td class="px-6 py-4 text-sm text-gray-900 font-bold">{{ $ekskul->nama_ekskul }}</td>
                <td class="px-6 py-4 text-sm text-gray-600 font-semibold">{{ $nama_user }}</td>
                <td class="px-6 py-4 text-sm text-gray-600 text-center font-bold">{{ $ekskul->jumlah_anggota }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('erapor.pembina.ekskul.anggota', $ekskul->id) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-lg text-xs font-extrabold hover:bg-emerald-600 hover:text-white transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        Kelola
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium">Anda belum ditugaskan sebagai Pembina Ekstrakurikuler.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection