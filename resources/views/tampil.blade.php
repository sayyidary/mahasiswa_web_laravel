@extends('layout')

@section('title', 'Tampilkan Data Mahasiswa - Sistem Manajemen Mahasiswa')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-8 border-t-4 border-blue-600">
    <h2 class="text-3xl font-bold text-blue-600 mb-2">Data Mahasiswa</h2>
    <p class="text-gray-600 mb-6">Total: <span class="font-bold text-blue-600">{{ count($mahasiswaList) }} mahasiswa</span></p>

    @if ($mahasiswaList->count() > 0)
        <!-- Table Responsive -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-blue-100 border-b-2 border-blue-600">
                        <th class="px-6 py-3 text-left font-semibold text-blue-700">No.</th>
                        <th class="px-6 py-3 text-left font-semibold text-blue-700">NIM</th>
                        <th class="px-6 py-3 text-left font-semibold text-blue-700">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold text-blue-700">Jurusan</th>
                        <th class="px-6 py-3 text-left font-semibold text-blue-700">Tahun</th>
                        <th class="px-6 py-3 text-center font-semibold text-blue-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswaList as $index => $mahasiswa)
                    <tr class="border-b border-gray-200 hover:bg-blue-50 transition">
                        <td class="px-6 py-4 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">{{ $mahasiswa->nim }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $mahasiswa->nama }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $mahasiswa->jurusan }}</td>
                        <td class="px-6 py-4 text-gray-700">{{ $mahasiswa->tahun }}</td>
                        <td class="px-6 py-4 text-center">
                            <form method="POST" action="{{ route('mahasiswa.hapus', $mahasiswa->nim) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <div class="text-6xl mb-4">📭</div>
            <p class="text-2xl text-gray-600 font-semibold mb-4">Tidak ada data mahasiswa</p>
            <p class="text-gray-500 mb-6">Silakan tambahkan mahasiswa baru terlebih dahulu</p>
            <a href="{{ route('mahasiswa.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition font-semibold inline-block">
                ➕ Tambah Mahasiswa Pertama
            </a>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex gap-4 mt-8">
        <a href="{{ route('mahasiswa.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg transition font-semibold">
            ← Kembali ke Dashboard
        </a>
        @if ($mahasiswaList->count() > 0)
        <a href="{{ route('mahasiswa.cari') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg transition font-semibold">
            🔍 Cari Mahasiswa
        </a>
        @endif
    </div>
</div>
@endsection
