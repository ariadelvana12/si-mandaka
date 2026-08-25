<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Kartu Akun Pengguna</title>
    <style>
        /* Desain Umum */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f3f4f6; color: #111827; padding: 20px; }
        
        /* Tombol Print */
        .btn-print { background-color: #4f46e5; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: bold; font-size: 16px; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .btn-print:hover { background-color: #4338ca; }
        
        /* Grid Layout Kertas */
        .kertas-a4 { max-width: 210mm; margin: 0 auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        
        /* Desain Kartu Akun */
        .kartu { background-color: white; border: 2px dashed #9ca3af; border-radius: 12px; padding: 16px; box-sizing: border-box; page-break-inside: avoid; }
        .kartu-header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 12px; }
        .kartu-header h3 { margin: 0; font-size: 16px; color: #1e3a8a; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .kartu-header p { margin: 4px 0 0 0; font-size: 11px; color: #6b7280; font-weight: bold; }
        
        .kartu-body p { margin: 8px 0; font-size: 13px; border-bottom: 1px solid #f3f4f6; padding-bottom: 4px; }
        .kartu-body span.label { font-weight: bold; display: inline-block; width: 85px; color: #4b5563; }
        .kartu-body span.value { font-weight: 700; color: #111827; }
        .kartu-footer { margin-top: 12px; text-align: center; font-size: 10px; color: #ef4444; font-weight: bold; background: #fef2f2; padding: 6px; border-radius: 6px; }

        /* Pengaturan Cetak (Media Print) */
        @media print {
            body { background-color: white; padding: 0; }
            .no-print { display: none !important; }
            .kertas-a4 { max-width: 100%; margin: 0; grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .kartu { border: 1px dashed #6b7280; }
            @page { margin: 1cm; size: A4 portrait; }
        }
    </style>
</head>
<body>

    <!-- Tombol Khusus Layar Komputer (Tidak Ikut Tercetak) -->
    <div class="no-print" style="text-align: center; margin-bottom: 30px;">
        <button onclick="window.print()" class="btn-print">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Kartu Sekarang
        </button>
        <p style="color: #6b7280; font-size: 14px; margin-top: 10px;">Atur kertas ke ukuran <strong>A4</strong> dan hapus centang <em>"Headers and footers"</em> di pengaturan printer.</p>
    </div>

    <!-- Area Kartu Akun -->
    <div class="kertas-a4">
        @forelse($users as $user)
            <div class="kartu">
                <div class="kartu-header">
                    <h3>Kartu Akun Login</h3>
                    <p>Sistem Informasi Manajemen Sekolah</p>
                </div>
                <div class="kartu-body">
                    <p><span class="label">Nama</span> <span class="value">: {{ $user->name }}</span></p>
                    <p><span class="label">Username</span> <span class="value">: {{ $user->email }}</span></p>
                   <p><span class="label">Role Akses</span> <span class="value">: 
                        @php 
                            $roles = is_array($user->role) ? $user->role : (is_string($user->role) ? json_decode($user->role, true) : [$user->role]);
                            echo is_array($roles) ? implode(', ', $roles) : $user->role;
                        @endphp
                    </span></p>
                    <p><span class="label">Password</span> <span class="value">: <em>[Password Default / NIS]</em></span></p>
                </div>
                <div class="kartu-footer">
                    Jaga kerahasiaan kartu ini. Segera ubah password setelah login!
                </div>
            </div>
        @empty
            <div style="grid-column: span 2; text-align: center; padding: 50px;">
                Belum ada data pengguna yang bisa dicetak.
            </div>
        @endforelse
    </div>

</body>
</html>