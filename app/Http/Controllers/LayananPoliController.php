<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananPoliController extends Controller
{
    public function index(): View
    {
        $polis = Poli::all();
        return view('dashboard.admin.data_layanan.index', compact('polis'));
    }

    public function create(): View
    {
        return view('dashboard.admin.data_layanan.add');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'kodePoli' => 'required|string|max:50|unique:polis,kodePoli',
            'namaPoli' => 'required|string|max:100',
        ]);

        Poli::create($request->only(['kodePoli', 'namaPoli']));

        return redirect()->route('dashboard.admin.data_layanan.index')->with('success', 'Poli berhasil ditambahkan.');
    }

    public function edit(Poli $poli): View
    {
        return view('dashboard.admin.data_layanan.update', compact('poli'));
    }
    
    public function update(Request $request, Poli $poli): RedirectResponse
    {
        $request->validate([
            'kodePoli' => 'required|string|max:50|unique:polis,kodePoli,' . $poli->id,
            'namaPoli' => 'required|string|max:100',
        ]);
        
        $poli->update($request->only(['kodePoli', 'namaPoli']));

        return redirect()->route('dashboard.admin.data_layanan.index')->with('success', 'Poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        $poli->delete();
        return redirect()->route('dashboard.admin.data_layanan.index')->with('success', 'Poli berhasil dihapus.');
    }
}
