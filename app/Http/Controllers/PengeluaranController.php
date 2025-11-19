<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pengeluaran = Pengeluaran::when($search, function ($query, $search) {
                $query->where('keperluan', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pengeluaran', compact('pengeluaran'));
    }

    public function create()
    {
        return view('tambahpengeluaran');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keperluan' => 'required|string',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        Pengeluaran::create($request->all());
        return redirect()->route('pengeluaran')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('editpengeluaran', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keperluan' => 'required|string',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $pengeluaran->update($request->all());
        return redirect()->route('pengeluaran')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();
        return redirect()->route('pengeluaran')->with('success', 'Data berhasil dihapus!');
    }

    // 🟢 Untuk tampilan user + pencarian
    public function pengeluaranUser(Request $request)
    {
        $search = $request->input('search');

        $pengeluaran = Pengeluaran::when($search, function ($query, $search) {
                $query->where('keperluan', 'like', "%{$search}%")
                      ->orWhere('keterangan', 'like', "%{$search}%");
            })
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('pengeluaranuser', compact('pengeluaran'));
    }
}
