@extends('layouts.erapor')

@section('title', 'Data Catatan Wali Kelas')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Data Catatan Wali Kelas</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Kelola dan berikan catatan evaluasi untuk siswa di kelas perwalian Anda.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Nama Kelas</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Wali Kelas</th>
                        <th class="py-4 px-4 sm:px-6 font-bold text-center">Tingkat</th>
                        <th class="py-4 px-4 sm:px-6 font-bold text-center">Jumlah Siswa</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($dataKelas as $index => $kelas)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $dataKelas->firstItem() + $index }}</td>
                            <td class="py-4 px-4 sm:px-6 font-bold text-gray-900">{{ $kelas->nama_kelas }}</td>
                            <td class="py-4 px-4 sm:px-6 font-medium text-gray-700">{{ $user->nama_lengkap ?? $user->name }}</td>
                            <td class="py-4 px-4 sm:px-6 text-center font-bold text-gray-700">{{ $kelas->tingkat ?? '-' }}</td>
                            <td class="py-4 px-4 sm:px-6 text-center">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full font-semibold border border-gray-200">{{ $kelas->siswas_count }}</span>
                            </td>
                            <td class="py-4 px-4 sm:px-6 text-center">
                                <a href="{{ route('erapor.walas.catatan.input', $kelas->id) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200 hover:border-emerald-600 rounded-lg transition font-bold text-[13px] shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-gray-500 font-medium">Belum ada kelas yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($dataKelas->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50">
                {{ $dataKelas->links() }}
            </div>
        @endif
    </div>
@endsection