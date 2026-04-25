<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Sistem Manajemen Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-100">
    
    <nav class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 text-white shadow-2xl sticky top-0 z-50 backdrop-blur-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3 group">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg group-hover:bg-opacity-30 transition">
                        <span class="text-2xl">📚</span>
                    </div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-white to-blue-100 bg-clip-text text-transparent">Manajemen Mahasiswa</h1>
                </div>
                <div class="hidden md:flex space-x-1">
                    <a href="{{ route('mahasiswa.index') }}" class="px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 font-medium">📊 Dashboard</a>
                    <a href="{{ route('mahasiswa.create') }}" class="px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 font-medium">➕ Tambah</a>
                    <a href="{{ route('mahasiswa.tampil') }}" class="px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 font-medium">📋 Data</a>
                    <a href="{{ route('mahasiswa.cari') }}" class="px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 font-medium">🔍 Cari</a>
                    <a href="{{ route('mahasiswa.statistik') }}" class="px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all duration-300 font-medium">📈 Statistik</a>
                </div>
                <button class="md:hidden text-3xl hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition" onclick="toggleMenu()">☰</button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden mt-4 space-y-2 hidden pb-4 border-t border-white border-opacity-20 pt-4">
                <a href="{{ route('mahasiswa.index') }}" class="block px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all font-medium">📊 Dashboard</a>
                <a href="{{ route('mahasiswa.create') }}" class="block px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all font-medium">➕ Tambah</a>
                <a href="{{ route('mahasiswa.tampil') }}" class="block px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all font-medium">📋 Data</a>
                <a href="{{ route('mahasiswa.cari') }}" class="block px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all font-medium">🔍 Cari</a>
                <a href="{{ route('mahasiswa.statistik') }}" class="block px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-20 transition-all font-medium">📈 Statistik</a>
            </div>
        </div>
    </nav>

    
    <div class="container mx-auto px-4 mt-6">
        @if ($errors->any())
            <div class="bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg mb-4 shadow-md flex items-center gap-4 animate-slideDown">
                <div class="text-2xl">✕</div>
                <div>
                    <p class="font-semibold">Error!</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-lg mb-4 shadow-md flex items-center gap-4 animate-slideDown" role="alert">
                <div class="text-2xl">✓</div>
                <div>
                    <p class="font-semibold">Berhasil!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if (session('warning'))
            <div class="bg-gradient-to-r from-yellow-50 to-yellow-50 border-l-4 border-yellow-500 text-yellow-800 px-6 py-4 rounded-lg mb-4 shadow-md flex items-center gap-4 animate-slideDown" role="alert">
                <div class="text-2xl">⚠</div>
                <div>
                    <p class="font-semibold">Perhatian!</p>
                    <p class="text-sm">{{ session('warning') }}</p>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-gradient-to-r from-red-50 to-red-50 border-l-4 border-red-500 text-red-800 px-6 py-4 rounded-lg mb-4 shadow-md flex items-center gap-4 animate-slideDown" role="alert">
                <div class="text-2xl">✕</div>
                <div>
                    <p class="font-semibold">Error!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
            </div>
        @endif
    </div>

    
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    
    <footer class="bg-gray-800 text-white text-center py-6 mt-12">
        <p>&copy; 2026 Sistem Manajemen Mahasiswa. All rights reserved.by sayid</p>
    </footer>

    
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>
