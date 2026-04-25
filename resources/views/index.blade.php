@extends('layout')

@section('title', 'Dashboard - Sistem Manajemen Mahasiswa')

@section('content')

<div class="relative mb-12 overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 rounded-2xl p-10 text-white shadow-2xl">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold mb-2">Selamat Datang! 👋</h1>
                <p class="text-blue-100 text-lg">Kelola data mahasiswa dengan mudah dan efisien</p>
            </div>
            <div class="text-6xl opacity-20">📚</div>
        </div>
    </div>
</div>

<div class="mb-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">📊 Ringkasan Data</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 p-6 border-t-4 border-blue-500 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium mb-2">Total Mahasiswa</p>
                    <p class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">{{ $totalMahasiswa }}</p>
                </div>
                <div class="bg-gradient-to-br from-blue-100 to-blue-50 rounded-full p-5 group-hover:scale-110 transition-transform">
                    <span class="text-3xl">👥</span>
                </div>
            </div>
            <p class="text-xs text-blue-600 mt-4 font-semibold">Total terdaftar dalam sistem</p>
        </div>

        <!-- Card Tambah -->
        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 p-6 border-t-4 border-emerald-500 transform hover:-translate-y-1 cursor-pointer" onclick="window.location.href='{{ route('mahasiswa.create') }}'">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium mb-2">Tambah Data</p>
                    <p class="text-2xl font-bold text-emerald-600">Baru</p>
                </div>
                <div class="bg-gradient-to-br from-emerald-100 to-emerald-50 rounded-full p-5 group-hover:scale-110 transition-transform">
                    <span class="text-3xl">➕</span>
                </div>
            </div>
            <p class="text-xs text-emerald-600 mt-4 font-semibold">Tambahkan mahasiswa baru</p>
        </div>

        <!-- Card Lihat Data -->
        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 p-6 border-t-4 border-violet-500 transform hover:-translate-y-1 cursor-pointer" onclick="window.location.href='{{ route('mahasiswa.tampil') }}'">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium mb-2">Tampilkan</p>
                    <p class="text-2xl font-bold text-violet-600">Semua</p>
                </div>
                <div class="bg-gradient-to-br from-violet-100 to-violet-50 rounded-full p-5 group-hover:scale-110 transition-transform">
                    <span class="text-3xl">📋</span>
                </div>
            </div>
            <p class="text-xs text-violet-600 mt-4 font-semibold">Lihat semua data mahasiswa</p>
        </div>

        <!-- Card Cari -->
        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 p-6 border-t-4 border-orange-500 transform hover:-translate-y-1 cursor-pointer" onclick="window.location.href='{{ route('mahasiswa.cari') }}'">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium mb-2">Cari Data</p>
                    <p class="text-2xl font-bold text-orange-600">NIM</p>
                </div>
                <div class="bg-gradient-to-br from-orange-100 to-orange-50 rounded-full p-5 group-hover:scale-110 transition-transform">
                    <span class="text-3xl">🔍</span>
                </div>
            </div>
            <p class="text-xs text-orange-600 mt-4 font-semibold">Cari berdasarkan NIM</p>
        </div>
    </div>
</div>

<!-- Action Cards Section -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">🎯 Menu Utama</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Tambah Mahasiswa Card -->
        <a href="{{ route('mahasiswa.create') }}" class="group relative overflow-hidden">
            <div class="bg-gradient-to-br from-emerald-400 via-emerald-500 to-emerald-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="absolute top-0 right-0 opacity-10 text-6xl group-hover:scale-125 transition-transform duration-300">✏️</div>
                <div class="relative z-10">
                    <div class="text-4xl mb-3">➕</div>
                    <h3 class="text-2xl font-bold mb-2">Input Mahasiswa</h3>
                    <p class="text-emerald-100 text-sm leading-relaxed">Tambahkan data mahasiswa baru dengan mudah ke dalam sistem database</p>
                    <div class="mt-6 inline-flex items-center text-sm font-semibold bg-white bg-opacity-20 px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                        Mulai Sekarang <span class="ml-2">→</span>
                    </div>
                </div>
            </div>
        </a>

        <!-- Lihat Data Card -->
        <a href="{{ route('mahasiswa.tampil') }}" class="group relative overflow-hidden">
            <div class="bg-gradient-to-br from-violet-400 via-violet-500 to-purple-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="absolute top-0 right-0 opacity-10 text-6xl group-hover:scale-125 transition-transform duration-300">📊</div>
                <div class="relative z-10">
                    <div class="text-4xl mb-3">📋</div>
                    <h3 class="text-2xl font-bold mb-2">Lihat Semua Data</h3>
                    <p class="text-violet-100 text-sm leading-relaxed">Tampilkan seluruh daftar mahasiswa yang terdaftar dalam sistem</p>
                    <div class="mt-6 inline-flex items-center text-sm font-semibold bg-white bg-opacity-20 px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                        Lihat Sekarang <span class="ml-2">→</span>
                    </div>
                </div>
            </div>
        </a>

        <!-- Cari Mahasiswa Card -->
        <a href="{{ route('mahasiswa.cari') }}" class="group relative overflow-hidden">
            <div class="bg-gradient-to-br from-orange-400 via-orange-500 to-red-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="absolute top-0 right-0 opacity-10 text-6xl group-hover:scale-125 transition-transform duration-300">🔎</div>
                <div class="relative z-10">
                    <div class="text-4xl mb-3">🔍</div>
                    <h3 class="text-2xl font-bold mb-2">Cari Mahasiswa</h3>
                    <p class="text-orange-100 text-sm leading-relaxed">Cari data mahasiswa berdasarkan NIM dengan cepat dan akurat</p>
                    <div class="mt-6 inline-flex items-center text-sm font-semibold bg-white bg-opacity-20 px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                        Cari Sekarang <span class="ml-2">→</span>
                    </div>
                </div>
            </div>
        </a>

        <!-- Statistik Card -->
        <a href="{{ route('mahasiswa.statistik') }}" class="group relative overflow-hidden">
            <div class="bg-gradient-to-br from-cyan-400 via-cyan-500 to-blue-600 rounded-2xl p-8 text-white shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                <div class="absolute top-0 right-0 opacity-10 text-6xl group-hover:scale-125 transition-transform duration-300">📈</div>
                <div class="relative z-10">
                    <div class="text-4xl mb-3">📊</div>
                    <h3 class="text-2xl font-bold mb-2">Statistik Jurusan</h3>
                    <p class="text-cyan-100 text-sm leading-relaxed">Lihat analisis data mahasiswa berdasarkan jurusan masing-masing</p>
                    <div class="mt-6 inline-flex items-center text-sm font-semibold bg-white bg-opacity-20 px-4 py-2 rounded-lg hover:bg-opacity-30 transition">
                        Analisis <span class="ml-2">→</span>
                    </div>
                </div>
            </div>
        </a>

    </div>
</div>

<!-- Info Section -->
<div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 border-l-4 border-blue-600">
    <h3 class="text-xl font-semibold text-blue-800 mb-4">ℹ️ Informasi Sistem</h3>
    <ul class="text-blue-700 space-y-2">
        <li>✓ Sistem ini membantu mengelola data mahasiswa dengan efisien</li>
        <li>✓ Fitur pencarian memudahkan menemukan data mahasiswa tertentu</li>
        <li>✓ Statistik memberikan analisis data mahasiswa per jurusan</li>
        <li>✓ Data disimpan dengan aman di database</li>
    </ul>
</div>
@endsection
