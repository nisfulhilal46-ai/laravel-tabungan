<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;

class TabunganController extends Controller
{
    public function index()
    {
        // Ambil semua data tabungan
        $tabungans = Tabungan::orderBy('id', 'desc')->get();

        // Hitung total semua jumlah tabungan
        $total = Tabungan::sum('jumlah');

        // Kirim ke view
        return view('home', compact('tabungans', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        Tabungan::create([
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Tabungan berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $tabungan = Tabungan::findOrFail($id);
        $tabungan->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

        public function edit($id)
    {
        $tabungan = Tabungan::findOrFail($id);
    return view('tabungan.edit', compact('tabungan'));
    }

        public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'jumlah' => 'required|numeric',
            'keterangan' => 'required|string|max:255',
        ]);

        // Ambil data tabungan berdasarkan ID
        $tabungan = Tabungan::findOrFail($id);

        // Update data
        $tabungan->update([
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('tabungan.index')->with('success', 'Data tabungan berhasil diperbarui!');
    }


}
