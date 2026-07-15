<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD VIRA - Data Jurusan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }</style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col">

    <nav class="bg-white border-b border-slate-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-3.5 py-2 rounded-xl flex items-center space-x-1.5 transition-all">
                <i class="fas fa-arrow-left"></i> <span>Kembali ke Beranda</span>
            </a>
            <span class="text-sm font-extrabold text-slate-900">SIAKAD <span class="text-emerald-600">VIRA</span></span>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto w-full px-6 py-12 flex-grow">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Program Studi & Kurikulum</h1>
                <p class="text-slate-400 text-xs mt-1">Daftar Jurusan aktif bersertifikasi BAN-PT.</p>
            </div>
            <a href="#" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-emerald-100 flex items-center space-x-2 transition-all">
                <i class="fas fa-folder-plus"></i> <span>Buat Program Studi Baru</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 text-slate-400 font-bold text-[11px] uppercase tracking-wider border-b border-slate-100">
                            <th class="px-6 py-4.5">Kode Prodi</th>
                            <th class="px-6 py-4.5">Nama Program Studi</th>
                            <th class="px-6 py-4.5">Jenjang Pendidikan</th>
                            <th class="px-6 py-4.5">Akreditasi Negara</th>
                            <th class="px-6 py-4.5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-emerald-600 text-sm">SI-02</td>
                            <td class="px-6 py-4 text-slate-900 font-bold text-sm">Sistem Informasi</td>
                            <td class="px-6 py-4 text-slate-500 font-medium">S1 (Strata Satu)</td>
                            <td class="px-6 py-4"><span class="bg-emerald-50 text-emerald-700 text-[10px] px-3 py-1 rounded-full font-extrabold shadow-sm border border-emerald-200">Unggul (A)</span></td>
                            <td class="px-6 py-4 text-center space-x-1">
                                <button class="w-7 h-7 bg-slate-50 hover:bg-emerald-50 text-slate-400 hover:text-emerald-600 rounded-lg transition-colors"><i class="fas fa-edit"></i></button>
                                <button class="w-7 h-7 bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 rounded-lg transition-colors"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>