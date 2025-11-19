<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    // 🟢 Menampilkan semua data guru di halaman admin
    public function index()
    {
        $guru = Guru::orderBy('id', 'desc')->get();
        return view('guru', compact('guru'));
    }

    // 🟢 Form tambah data guru
    public function create()
    {
        return view('tambahguru');
    }

    // 🟢 Simpan data guru baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'mapel' => 'required|string|max:100',
            'jenis_kelamin' => 'required|string|max:10',
            'no_hp' => 'required|string|max:20',
        ]);

        Guru::create($request->all());
        return redirect()->route('guru')->with('success', 'Data guru berhasil ditambahkan!');
    }

    // 🟢 Form edit data guru
    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('editguru', compact('guru'));
    }

    // 🟢 Update data guru
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'mapel' => 'required|string|max:100',
            'jenis_kelamin' => 'required|string|max:10',
            'no_hp' => 'required|string|max:20',
        ]);

        $guru = Guru::findOrFail($id);
        $guru->update($request->all());

        return redirect()->route('guru')->with('success', 'Data guru berhasil diperbarui!');
    }

    // 🟢 Hapus data guru
    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('guru')->with('success', 'Data guru berhasil dihapus!');
    }

    // 🟢 Menampilkan data guru untuk halaman user
    public function guruUser(Request $request)
    {
        $search = $request->input('search');

        // Jika user mencari guru berdasarkan nama atau mapel
        $guru = Guru::when($search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('mapel', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('guruuser', compact('guru'));
    }
}
