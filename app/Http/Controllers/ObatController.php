<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obatList = Obat::latest()->get();
        return view('obat.index', compact('obatList'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'dosis'     => 'nullable|string|max:100',
            'frekuensi' => 'nullable|string|max:100',
            'catatan'   => 'nullable|string',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'dosis'     => $request->dosis,
            'frekuensi' => $request->frekuensi,
            'catatan'   => $request->catatan,
            'aktif'     => true,
        ]);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan!');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'dosis'     => 'nullable|string|max:100',
            'frekuensi' => 'nullable|string|max:100',
            'catatan'   => 'nullable|string',
            'aktif'     => 'boolean',
        ]);

        $obat->update([
            'nama_obat' => $request->nama_obat,
            'dosis'     => $request->dosis,
            'frekuensi' => $request->frekuensi,
            'catatan'   => $request->catatan,
            'aktif'     => $request->has('aktif') ? true : false,
        ]);

        return redirect()->route('obat.index')->with('success', 'Obat berhasil diperbarui!');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();
        return redirect()->route('obat.index')->with('success', 'Obat berhasil dihapus!');
    }
}
