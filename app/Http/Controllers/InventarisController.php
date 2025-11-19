<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::all();
        return view('inventaris', compact('inventaris'));
    }

    public function create()
    {
        return view('tambahinventaris');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|integer',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'keterangan' => 'nullable'
        ]);

        Inventaris::create($request->all());

        return redirect()->route('inventaris')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Inventaris $inventaris)
    {
        return view('editinventaris', compact('inventaris'));
    }

    public function update(Request $request, Inventaris $inventaris)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|integer',
            'lokasi' => 'required',
            'kondisi' => 'required',
            'keterangan' => 'nullable'
        ]);

        $inventaris->update($request->all());

        return redirect()->route('inventaris')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Inventaris $inventaris)
    {
        $inventaris->delete();
        return redirect()->route('inventaris')->with('success', 'Data berhasil dihapus!');
    }

    // ===== METHOD UNTUK USER DENGAN PENCARIAN =====
    public function inventarisUser(Request $request)
    {
        $query = Inventaris::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
        }

        $inventaris = $query->get();
        return view('inventarisuser', compact('inventaris'));
    }
}
