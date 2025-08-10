<?php

namespace App\Http\Controllers;

use App\Models\Tindakan;
use Illuminate\Http\Request;

class TindakanController extends Controller
{
    public function index()
    {
        $tindakans = Tindakan::all();
        return view('dashboard.admin.data_tindakan.index', compact('tindakans'));
    }

    public function create()
    {
        return view('dashboard.admin.data_tindakan.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tindakan' => 'required|string|max:255',
            'harga' => 'required|numeric',
        ]);

        Tindakan::create([
            'nama_tindakan' => $request->nama_tindakan,
            'harga' => $request->harga,
        ]);

        return redirect()->route('dashboard.admin.data_tindakan.index')
            ->with('success', 'Tindakan berhasil ditambahkan.');
    }

    public function edit(Tindakan $tindakan)
    {
        return view('dashboard.admin.data_tindakan.update', compact('tindakan'));
    }

    public function update(Request $request, Tindakan $tindakan)
    {
        $request->validate([
            'nama_tindakan' => 'required|string|max:255',
            'harga' => 'required|numeric',
        ]);

        $tindakan->update([
            'nama_tindakan' => $request->nama_tindakan,
            'harga' => $request->harga,
        ]);

        return redirect()->route('dashboard.admin.data_tindakan.index')
            ->with('success', 'Tindakan berhasil diperbarui.');
    }

    public function destroy(Tindakan $tindakan)
    {
        $tindakan->delete();

        return redirect()->route('dashboard.admin.data_tindakan.index')
            ->with('success', 'Tindakan berhasil dihapus.');
    }
}
