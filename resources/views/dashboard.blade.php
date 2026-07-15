<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIAKAD</title>
    <!-- Menggunakan Tailwind CSS Premium -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Icon FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Navbar Utama -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-indigo-600 text-white p-2.5 rounded-xl shadow-md">
                    <i class="fas fa-graduation-cap text-lg"></i>
                </div>
                <span class="text-xl font-bold text-slate-900 tracking-tight">SIAKAD <span class="text-indigo-600">ITBSS</span></span>
            </div>
            
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-slate-600 bg-slate-100 py-1.5 px-3 rounded-lg">
                    <i class="far fa-user mr-1 text-slate-400"></i> {{ Auth::user()->name ?? 'Pengguna' }}
                </span>
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                    @csrf
                    <button type="submit" class="text-sm bg-red-50 hover:bg-red-100 text-red-600 font-semibold py-2 px-4 rounded-xl transition-all">
                        <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Dashboard -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">Selamat Datang Kembali! 👋</h1>
            <p class="text-slate-500 text-sm">Silakan pilih menu di bawah ini untuk mengelola data akademik SIAKAD Anda.</p>
        </div>

        <!-- Grid Menu Navigasi Data Master -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Card Dosen -->
            <a href="{{ route('dosen.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-indigo-500/50 transition-all duration-300">
                <div class="bg-indigo-50 text-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-user-tie text-xl"></i>
                </div>
                <h3 class="font-bold text-slate-900 group-hover:text-indigo-600 transition-colors mb-1 text-base">Data Dosen</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Kelola data dosen pengajar, NIDN, dan profil staf pengajar.</p>
            </a>

            <!-- Card Mahasiswa -->
            <a href="{{ route('mahasiswa.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-pink-500/50 transition-all duration-300">
                <div class="bg-pink-50 text-pink-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 group-hover:bg-pink-600 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <h3 class="font-bold text-slate-900 group-hover:text-pink-600 transition-colors mb-1 text-base">Data Mahasiswa</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Pendaftaran mahasiswa baru, pencarian NIM, dan informasi kelas.</p>
            </a>

            <!-- Card Jurusan -->
            <a href="{{ route('jurusan.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-500/50 transition-all duration-300">
                <div class="bg-emerald-50 text-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
                <h3 class="font-bold text-slate-900 group-hover:text-emerald-600 transition-colors mb-1 text-base">Data Jurusan</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Atur program studi, kode jurusan, dan rumpun ilmu fakultas.</p>
            </a>

            <!-- Card Kelas -->
            <a href="{{ route('kelas.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-amber-500/50 transition-all duration-300">
                <div class="bg-amber-50 text-amber-500 w-12 h-12 rounded-xl flex items-center justify-center mb-5 group-hover:bg-amber-600 group-hover:text-white transition-all duration-300">
                    <i class="fas fa-door-open text-xl"></i>
                </div>
                <h3 class="font-bold text-slate-900 group-hover:text-amber-600 transition-colors mb-1 text-base">Data Kelas</h3>
                <p class="text-slate-400 text-xs leading-relaxed">Manajemen ruang perkuliahan, kode kelas, dan jadwal kapasitas.</p>
            </a>

        </div>
    </main>

</body>
</html>