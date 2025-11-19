<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::all();
        return view('pembayaran', compact('pembayaran'));
    }

    public function create()
    {
        return view('tambahpembayaran');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        Pembayaran::create($request->all());
        return redirect()->route('pembayaran')->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        return view('editpembayaran', compact('pembayaran'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas' => 'required',
            'tanggal' => 'required|date',
            'jumlah' => 'required|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $pembayaran->update($request->all());
        return redirect()->route('pembayaran')->with('success', 'Data pembayaran berhasil diupdate.');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('pembayaran')->with('success', 'Data pembayaran berhasil dihapus.');
    }

    // ✅ UNTUK USER (DENGAN FITUR PENCARIAN)
    public function pembayaranUser(Request $request)
    {
        $search = $request->input('search');

        $pembayaran = Pembayaran::when($search, function ($query, $search) {
            $query->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%");
        })->get();

        return view('pembayaranuser', compact('pembayaran', 'search'));
    }
}
