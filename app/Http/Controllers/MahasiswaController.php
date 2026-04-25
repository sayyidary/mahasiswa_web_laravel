<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();

        return view('index', compact('totalMahasiswa'));
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required|string',
            'jurusan' => 'required|string',
            'tahun' => 'required|integer',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function tampil()
    {
        $mahasiswaList = Mahasiswa::all();
        return view('tampil', compact('mahasiswaList'));
    }

    public function cariForm()
    {
        return view('cari');
    }

    public function cari(Request $request)
    {
        $nim = $request->input('nim');
        $mahasiswaList = Mahasiswa::where('nim', 'like', "%{$nim}%")->get();

        return view('tampil', compact('mahasiswaList'));
    }

    public function hapus($nim)
    {
        Mahasiswa::where('nim', $nim)->delete();

        return redirect()->route('mahasiswa.tampil')->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function statistik()
    {
        $statistikData = Mahasiswa::select('jurusan', DB::raw('count(*) as total'))
            ->groupBy('jurusan')
            ->get();

        $totalMahasiswa = Mahasiswa::count();

        return view('statistik', compact('statistikData', 'totalMahasiswa'));
    }
}