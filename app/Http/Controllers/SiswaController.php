<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // 🔍 Menampilkan data siswa + fitur pencarian (untuk admin)
    public function index(Request $request)
    {
        // Ambil kata kunci dari input search (jika ada)
        $search = $request->input('search');

        // Jika ada keyword, filter data berdasarkan nama atau kelas
        $siswa = Siswa::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        // Kirim data ke view admin
        return view('siswa', compact('siswa'));
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
        Siswa::create($request->all());
        return redirect()->route('siswa')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswaedit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());
        return redirect()->route('siswa')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return redirect()->route('siswa')->with('success', 'Data siswa berhasil dihapus!');
    }

    // 🟢 Halaman user (menampilkan data siswa untuk user biasa) + pencarian
    public function siswaUser(Request $request)
    {
        // Ambil keyword dari input pencarian user
        $search = $request->input('search');

        // Filter data jika ada pencarian
        $siswa = Siswa::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        // Kirim data ke view siswauser.blade.php
        return view('siswauser', compact('siswa'));
    }
}
