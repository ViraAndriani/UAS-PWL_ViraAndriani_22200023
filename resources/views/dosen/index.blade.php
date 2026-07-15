<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD VIRA - Data Dosen</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }</style>
</head>
<body class="text-slate-800 min-h-screen flex flex-col justify-between">

    <nav class="bg-white border-b border-slate-100 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3.5 py-2 rounded-xl flex items-center space-x-1.5 transition-all">
                <i class="fas fa-arrow-left"></i> <span>Kembali ke Beranda</span>
            </a>
            <span class="text-sm font-extrabold text-slate-900">SIAKAD <span class="text-indigo-600">VIRA</span></span>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto w-full px-6 py-12 flex-grow">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen Informasi Dosen</h1>
                <p class="text-slate-400 text-xs mt-1">Daftar biodata dan riwayat fungsional dosen pengajar.</p>
            </div>
            <a href="{{ route('dosen.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl font-bold text-xs shadow-md shadow-indigo-100 flex items-center space-x-2 transition-all">
                <i class="fas fa-user-plus"></i> <span>Registrasi Dosen Baru</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 font-bold text-[11px] uppercase tracking-wider border-b border-slate-100">
                        <th class="px-6 py-4">Nama Dosen</th>
                        <th class="px-6 py-4">NIDN</th>
                        <th class="px-6 py-4">Spesialisasi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-6 py-4 font-bold text-slate-900">Dr. Ahmad Hidayat, M.T.</td>
                        <td class="px-6 py-4 text-slate-500 font-mono">0412088501</td>
                        <td class="px-6 py-4 text-slate-600">Pemrograman Web Lanjut</td>
                        <td class="px-6 py-4 text-center space-x-1">
                            <button class="px-2.5 py-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 transition-colors"><i class="fas fa-edit mr-1"></i> Edit</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <footer class="w-full bg-white border-t border-slate-100 py-5 text-center text-[11px] text-slate-400 shadow-inner">
        <p>&copy; 2026 <span class="font-semibold text-slate-600">SIAKAD Vira Andriani</span>.</p>
    </footer>
</body>
</html>