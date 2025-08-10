<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Obat;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::all();
        return view('dashboard.admin.data_obat.index', compact('obats'));
    }

    public function create()
    {
        return view('dashboard.admin.data_obat.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'harga' => 'required|string|max:50',
            'stok' => 'required|string|max:50',
            'status' => 'required|in:Tersedia,Habis',
        ]);

        Obat::create($request->all());

        return redirect()->route('dashboard.admin.data_obat.index')->with('success', 'Data obat berhasil ditambahkan');
    }

    public function edit(Obat $obat)
    {
        return view('dashboard.admin.data_obat.update', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'harga' => 'required|string|max:50',
            'stok' => 'required|string|max:50',
            'status' => 'required|in:Tersedia,Habis',
        ]);

        $obat->update($request->all());

        return redirect()->route('dashboard.admin.data_obat.index')->with('success', 'Data obat berhasil diperbarui');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()->route('dashboard.admin.data_obat.index')->with('success', 'Data obat berhasil dihapus');
    }
}
