@extends('layout')

@section('title', 'Tambah Mahasiswa - Sistem Manajemen Mahasiswa')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600">
        <h2 class="text-3xl font-bold text-blue-600 mb-2">Tambah Mahasiswa Baru</h2>
        <p class="text-gray-600 mb-6">Isi form di bawah untuk menambahkan mahasiswa baru</p>

        <form method="POST" action="{{ route('mahasiswa.store') }}" class="space-y-6">
            @csrf

            <!-- NIM Input -->
            <div>
                <label for="nim" class="block text-sm font-semibold text-gray-700 mb-2">NIM <span class="text-red-500">*</span></label>
                <input 
                    type="text" 
                    id="nim" 
                    name="nim" 
                    placeholder="Masukkan NIM" 
                    value="{{ old('nim') }}"
                    required
                    class="w-full px-4 py-2 border @error('nim') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
                >
                <p class="text-gray-500 text-xs mt-1">Contoh: 2201001234</p>
                @error('nim')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Input -->
            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                <input 
                    type="text" 
                    id="nama" 
                    name="nama" 
                    placeholder="Masukkan nama lengkap" 
                    value="{{ old('nama') }}"
                    required
                    class="w-full px-4 py-2 border @error('nama') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
                >
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jurusan Select -->
            <div>
                <label for="jurusan" class="block text-sm font-semibold text-gray-700 mb-2">Jurusan <span class="text-red-500">*</span></label>
                <select 
                    id="jurusan" 
                    name="jurusan" 
                    required
                    class="w-full px-4 py-2 border @error('jurusan') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
                >
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Teknik Informatika" {{ old('jurusan') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                    <option value="Teknik Elektro" {{ old('jurusan') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                    <option value="Teknik Mesin" {{ old('jurusan') == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                    <option value="Teknik Sipil" {{ old('jurusan') == 'Teknik Sipil' ? 'selected' : '' }}>Teknik Sipil</option>
                    <option value="Sistem Informasi" {{ old('jurusan') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                </select>
                @error('jurusan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Input -->
            <div>
                <label for="tahun" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Masuk <span class="text-red-500">*</span></label>
                <input 
                    type="number" 
                    id="tahun" 
                    name="tahun" 
                    placeholder="Contoh: 2022" 
                    min="1990" 
                    max="2099"
                    value="{{ old('tahun') }}"
                    required
                    class="w-full px-4 py-2 border @error('tahun') border-red-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent"
                >
                @error('tahun')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Button Group -->
            <div class="flex gap-4 pt-6">
                <button 
                    type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition"
                >
                    ✓ Simpan Mahasiswa
                </button>
                <a 
                    href="{{ route('mahasiswa.index') }}" 
                    class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-3 px-4 rounded-lg transition text-center"
                >
                    ✕ Batal
                </a>
            </div>
        </form>
    </div>

    <!-- Tips Box -->
    <div class="mt-8 bg-blue-100 border-l-4 border-blue-600 p-6 rounded-lg">
        <h3 class="font-semibold text-blue-800 mb-3">💡 Tips Pengisian</h3>
        <ul class="text-blue-700 space-y-2 text-sm">
            <li>• NIM harus unik dan tidak boleh duplikat</li>
            <li>• Pastikan nama ditulis dengan lengkap</li>
            <li>• Pilih jurusan yang sesuai dengan mahasiswa</li>
            <li>• Tahun masuk harus angka (contoh: 2022)</li>
        </ul>
    </div>
</div>
@endsection
