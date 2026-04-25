@extends('layout')

@section('title', 'Statistik Mahasiswa - Sistem Manajemen Mahasiswa')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600">
    <h2 class="text-3xl font-bold text-blue-600 mb-2">Statistik Mahasiswa</h2>
    <p class="text-gray-600 mb-6">Analisis jumlah mahasiswa berdasarkan jurusan</p>

    @if ($statistikData->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <!-- Statistik Table -->
        <div>
            <h3 class="text-xl font-bold text-blue-600 mb-4">📊 Rincian per Jurusan</h3>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-blue-100 border-b-2 border-blue-600">
                            <th class="px-6 py-3 text-left font-semibold text-blue-700">Jurusan</th>
                            <th class="px-6 py-3 text-center font-semibold text-blue-700">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($statistikData as $item)
                        <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                            <td class="px-6 py-4 text-gray-700">{{ $item->jurusan }}</td>
                            <td class="px-6 py-4 text-center font-bold text-blue-600">{{ $item->total }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="space-y-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-gray-100 text-sm">Total Mahasiswa</p>
                <p class="text-4xl font-bold mt-2">{{ $totalMahasiswa }}</p>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-gray-100 text-sm">Total Jurusan</p>
                <p class="text-4xl font-bold mt-2">{{ $statistikData->count() }}</p>
            </div>

            @if ($totalMahasiswa > 0)
            <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-lg shadow-lg p-6 text-white">
                <p class="text-gray-100 text-sm">Rata-rata Mahasiswa/Jurusan</p>
                <p class="text-4xl font-bold mt-2">{{ number_format($totalMahasiswa / $statistikData->count(), 1) }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Jurusan Cards -->
    <div class="mb-8">
        <h3 class="text-xl font-bold text-blue-600 mb-4">🎓 Detail Jurusan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($statistikData as $item)
            <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg p-6 border-l-4 border-blue-600">
                <h4 class="font-bold text-blue-800 mb-2">{{ $item->jurusan }}</h4>
                <div class="flex items-end gap-4">
                    <div class="flex-1">
                        <div class="w-full bg-blue-300 rounded-full h-2"></div>
                        <p class="text-xs text-gray-600 mt-2">
                            {{ number_format(($item->total / $totalMahasiswa * 100), 1) }}% dari total
                        </p>
                    </div>
                    <p class="text-2xl font-bold text-blue-700">{{ $item->total }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @else
    <!-- Empty State -->
    <div class="text-center py-12">
        <div class="text-6xl mb-4">📭</div>
        <p class="text-2xl text-gray-600 font-semibold mb-4">Tidak ada data statistik</p>
        <p class="text-gray-500 mb-6">Silakan tambahkan mahasiswa terlebih dahulu</p>
        <a href="{{ route('mahasiswa.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition font-semibold inline-block">
            ➕ Tambah Mahasiswa
        </a>
    </div>
    @endif

    <!-- Action Button -->
    <div class="flex gap-4 mt-8">
        <a href="{{ route('mahasiswa.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg transition font-semibold">
            ← Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
