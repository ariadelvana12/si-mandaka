@extends('layouts.erapor')

@section('title', 'Data Pengguna')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Pengguna</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Data tersinkronisasi otomatis (Read-Only) dengan sistem utama Si-Mandaka.</p>
        </div>
        <!-- Tombol Tambah Dihapus Sesuai Permintaan -->
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- 🌟 Header Tabel (Form Search, Filter, Sort) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.pengguna') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <!-- Kotak Pencarian -->
                <div class="relative w-full sm:max-w-xs flex items-center">
                    <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm">
                    
                    <!-- Tombol Submit Search -->
                    <button type="submit" class="hidden">Cari</button>
                </div>
                
                <!-- Kotak Filter & Sort -->
                <div class="flex items-center gap-3 shrink-0">
                    
                    <!-- Filter Peran -->
                    <div class="relative">
                        <select name="role_filter" onchange="this.form.submit()" class="pl-4 pr-10 py-2 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-maarif-600 appearance-none bg-white cursor-pointer shadow-sm hover:border-gray-300 transition-colors">
                            <option value="Semua" {{ request('role_filter') == 'Semua' ? 'selected' : '' }}>Semua Peran</option>
                            <option value="Admin" {{ request('role_filter') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Guru" {{ request('role_filter') == 'Guru' ? 'selected' : '' }}>Guru</option>
                            <option value="Siswa" {{ request('role_filter') == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <!-- Sort A-Z -->
                    <div class="relative">
                        <select name="sort" onchange="this.form.submit()" class="pl-4 pr-10 py-2 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-maarif-600 appearance-none bg-white cursor-pointer shadow-sm hover:border-gray-300 transition-colors">
                            <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Terlama</option>
                            <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>Nama (A - Z)</option>
                            <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>Nama (Z - A)</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path></svg>
                        </div>
                    </div>

                </div>
            </form>
        </div>

        <!-- Tabel Responsif -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold">Informasi Pengguna</th>
                        <th class="px-6 py-4 font-bold">Email / Identitas</th>
                        <th class="px-6 py-4 font-bold text-center">Hak Akses</th>
                        <!-- Kolom Aksi Dihapus Sesuai Permintaan -->
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengguna as $p)
                        @php
                            // Amankan pembacaan data array/json pada kolom role
                            $roleArr = is_array($p->role) ? $p->role : json_decode($p->role, true) ?? [$p->role];
                            $primaryRole = $roleArr[0] ?? 'User';
                            
                            // Penentuan Warna Badge Berdasarkan Role
                            $roleColor = match($primaryRole) {
                                'Admin' => 'bg-red-50 text-red-600 border-red-100',
                                'Guru' => 'bg-blue-50 text-blue-600 border-blue-100',
                                'Sekretaris' => 'bg-purple-50 text-purple-600 border-purple-100',
                                'Siswa' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                default => 'bg-gray-50 text-gray-600 border-gray-100'
                            };

                            $inisial = strtoupper(substr($p->name, 0, 2));
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors group bg-white">
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-maarif-50 border border-maarif-100 text-maarif-700 flex items-center justify-center font-extrabold text-sm shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 group-hover:text-maarif-700 transition-colors">{{ $p->name }}</div>
                                        <div class="text-[11px] text-gray-400 font-medium mt-0.5">Ditambahkan: {{ $p->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-600 text-sm">{{ $p->email ?? '-' }}</div>
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg text-[11px] font-extrabold uppercase border {{ $roleColor }}">
                                    {{ $primaryRole }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data pengguna yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 🌟 Area Pagination (Muncul jika data lebih dari 10) -->
        @if ($pengguna->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $pengguna->links() }}
            </div>
        @endif

    </div>
@endsection