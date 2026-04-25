@extends('layout')

@section('title', 'Cari Mahasiswa - Sistem Manajemen Mahasiswa')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600 mb-8">
        <h2 class="text-3xl font-bold text-blue-600 mb-2">Cari Mahasiswa</h2>
        <p class="text-gray-600 mb-6">Cari mahasiswa berdasarkan NIM</p>

        <form method="POST" action="{{ route('mahasiswa.cari_search') }}" class="space-y-6">
            @csrf
            <div class="flex gap-4">
                <input 
                    type="text" 
                    name="nim" 
                    placeholder="Masukkan NIM mahasiswa yang dicari..." 
                    value="{{ old('nim', $nimDicari) }}"
                    required
                    class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
                >
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition"
                >
                    🔍 Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Hasil Pencarian -->
    @if ($hasil)
    <div class="bg-white rounded-lg shadow-lg p-8 border-l-4 border-green-600">
        <h3 class="text-2xl font-bold text-green-600 mb-6">✓ Hasil Pencarian</h3>
        
        <div class="space-y-4">
            <div class="flex justify-between items-center py-3 border-b border-gray-200">
                <span class="text-gray-600 font-semibold">NIM:</span>
                <span class="text-gray-800">{{ $hasil->nim }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200">
                <span class="text-gray-600 font-semibold">Nama:</span>
                <span class="text-gray-800">{{ $hasil->nama }}</span>
            </div>
            <div class="flex justify-between items-center py-3 border-b border-gray-200">
                <span class="text-gray-600 font-semibold">Jurusan:</span>
                <span class="text-gray-800">{{ $hasil->jurusan }}</span>
            </div>
            <div class="flex justify-between items-center py-3">
                <span class="text-gray-600 font-semibold">Tahun Masuk:</span>
                <span class="text-gray-800">{{ $hasil->tahun }}</span>
            </div>
        </div>

        <div class="flex gap-4 mt-8">
            <form method="POST" action="{{ route('mahasiswa.hapus', $hasil->nim) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                    🗑️ Hapus Data
                </button>
            </form>
            <a href="{{ route('mahasiswa.cari') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                🔄 Cari Lagi
            </a>
        </div>
    </div>
    @endif

    <!-- Tips Box -->
    <div class="mt-8 bg-blue-100 border-l-4 border-blue-600 p-6 rounded-lg">
        <h3 class="font-semibold text-blue-800 mb-3">💡 Tips Pencarian</h3>
        <ul class="text-blue-700 space-y-2 text-sm">
            <li>• Masukkan NIM dengan tepat</li>
            <li>• NIM harus sesuai dengan data yang tersimpan di database</li>
            @if (!$hasil && $nimDicari)
            <li>• NIM "{{ $nimDicari }}" tidak ditemukan dalam database</li>
            @endif
        </ul>
    </div>
</div>
@endsection
