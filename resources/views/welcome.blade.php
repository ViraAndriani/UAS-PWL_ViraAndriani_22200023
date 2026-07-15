<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD VIRA - Sistem Informasi Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col justify-between">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <d<div class="flex items-center space-x-3">
                <div class="bg-indigo-600 text-white p-2.5 rounded-xl shadow-md shadow-indigo-200 flex-shrink-0">
                    <i class="fas fa-graduation-cap text-lg"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-xs font-bold text-indigo-600 tracking-wider uppercase leading-none mb-0.5">SIAKAD</span>
                    <span class="text-xs md:text-sm font-black text-slate-900 tracking-tight leading-tight uppercase">
                        Institut Teknologi & Bisnis <span class="text-indigo-600">Sabda Setia</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    <span class="text-xs font-semibold text-slate-600 bg-slate-100 py-2 px-4 rounded-xl">
                        <i class="far fa-user mr-1.5 text-slate-400"></i> {{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 text-red-600 font-bold py-2 px-4 rounded-xl transition-all">
                            <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs text-slate-600 hover:text-slate-900 font-bold py-2 px-4 transition-all">Masuk</a>
                    <a href="{{ route('register') }}" class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-xl shadow-md shadow-indigo-100 transition-all">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    <<main class="max-w-7xl mx-auto px-6 py-12 flex-grow flex flex-col justify-center items-center text-center">
        <div class="max-w-3xl mb-16">
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight leading-none mb-6">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-indigo-500">Sistem Informasi Akademik</span>
            </h1>
            <p class="text-slate-500 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Selamat Datang di Portal Utama Manajemen SIAKAD. Kelola dan pantau seluruh data perkuliahan secara terintegrasi, cepat, dan modern dalam satu dasbor praktis.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full max-w-6xl">

            <div class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-indigo-500/50 transition-all duration-300 flex flex-col justify-between items-center text-center">
                <div>
                    <div class="bg-indigo-50 text-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 mx-auto group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300">
                        <i class="fas fa-user-tie text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">Data Dosen</h3>
                    <p class="text-slate-400 text-xs leading-relaxed mb-6">Manajemen data tenaga pengajar aktif beserta NIDN dan profil dosen.</p>
                </div>
                @auth
                    <a href="{{ route('dosen.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 group-hover:text-indigo-600 transition-colors">Login untuk Akses <i class="fas fa-lock ml-1 text-[10px]"></i></a>
                @endauth
            </div>

            <div class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-emerald-500/50 transition-all duration-300 flex flex-col justify-between items-center text-center">
                <div>
                    <div class="bg-emerald-50 text-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 mx-auto group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                        <i class="fas fa-layer-group text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2 group-hover:text-emerald-600 transition-colors">Data Jurusan</h3>
                    <p class="text-slate-400 text-xs leading-relaxed mb-6">Daftar program studi fakultas lengkap dengan kode registrasi resmi.</p>
                </div>
                @auth
                    <a href="{{ route('jurusan.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-800 transition-colors">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 group-hover:text-emerald-600 transition-colors">Login untuk Akses <i class="fas fa-lock ml-1 text-[10px]"></i></a>
                @endauth
            </div>

            <div class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-amber-500/50 transition-all duration-300 flex flex-col justify-between items-center text-center">
                <div>
                    <div class="bg-amber-50 text-amber-500 w-12 h-12 rounded-xl flex items-center justify-center mb-5 mx-auto group-hover:bg-amber-600 group-hover:text-white transition-all duration-300">
                        <i class="fas fa-door-open text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2 group-hover:text-amber-600 transition-colors">Data Kelas</h3>
                    <p class="text-slate-400 text-xs leading-relaxed mb-6">Jadwal ruang perkuliahan reguler dan pembagian kapasitas kelas.</p>
                </div>
                @auth
                    <a href="{{ route('kelas.index') }}" class="text-xs font-bold text-amber-600 hover:text-amber-800 transition-colors">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 group-hover:text-amber-600 transition-colors">Login untuk Akses <i class="fas fa-lock ml-1 text-[10px]"></i></a>
                @endauth
            </div>

            <div class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-pink-500/50 transition-all duration-300 flex flex-col justify-between items-center text-center">
                <div>
                    <div class="bg-pink-50 text-pink-600 w-12 h-12 rounded-xl flex items-center justify-center mb-5 mx-auto group-hover:bg-pink-600 group-hover:text-white transition-all duration-300">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 mb-2 group-hover:text-pink-600 transition-colors">Data Mahasiswa</h3>
                    <p class="text-slate-400 text-xs leading-relaxed mb-6">Kelola informasi data akademis mahasiswa aktif beserta NIM lengkap.</p>
                </div>
                @auth
                    <a href="{{ route('mahasiswa.index') }}" class="text-xs font-bold text-pink-600 hover:text-pink-800 transition-colors">Lihat Detail <i class="fas fa-arrow-right ml-1"></i></a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-400 group-hover:text-pink-600 transition-colors">Login untuk Akses <i class="fas fa-lock ml-1 text-[10px]"></i></a>
                @endauth
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs text-slate-400">
        <p>&copy; 2026 SIAKAD Vira Andriani. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>