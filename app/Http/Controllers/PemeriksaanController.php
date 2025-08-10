<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\tindakan;
use App\Models\transaksi_obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Obat;

class PemeriksaanController extends Controller
{
    public function index(Request $request): View
    {
        $pendaftarans = Pendaftaran::with('pasien', 'poli', 'practitioner', 'tindakan', 'transaksi_obat')
            ->where('status', 0)
            ->orderBy('created_at', 'asc')
            ->get();
        $obats = Obat::orderBy('nama_obat')->get();
        $antrian_sekarang = $pendaftarans->first() ? $pendaftarans->first()->noAntrian : null;
        $antrian_selanjutnya = $pendaftarans->skip(1)->first() ? $pendaftarans->skip(1)->first()->noAntrian : null;
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();
        $transaksiObats = Transaksi_Obat::orderBy('id')->get();
        return view('dashboard.main-menu.antrian.index', compact('tindakans','transaksiObats','pendaftarans', 'antrian_sekarang', 'antrian_selanjutnya', 'obats'));
    }

    public function create(Request $request, $id): View
    {
        $pemeriksaan = Pendaftaran::with('pasien', 'poli','tindakan')->findOrFail($id);
        $tindakans = Tindakan::orderBy('nama_tindakan')->get(); 
        $obats = Obat::orderBy('nama_obat')->get();
        return view('dashboard.main-menu.antrian.pemeriksaan', compact('pemeriksaan', 'obats','tindakans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'id' => ['required', 'integer'],
            'keluhan' => ['nullable', 'string'],
            'kunjSakit' => ['nullable', 'string'],
            'suhu' => ['nullable', 'numeric'],
            'sistole' => ['nullable', 'numeric'],
            'diastole' => ['nullable', 'numeric'],
            'beratBadan' => ['nullable', 'numeric'],
            'tinggiBadan' => ['nullable', 'numeric'],
            'respRate' => ['nullable', 'numeric'],
            'lingkarPerut' => ['nullable', 'numeric'],
            'heartRate' => ['nullable', 'numeric'],
            'diagnosa' => ['nullable', 'string'],
            'tindakan_id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'transaksi_obat_id' => ['nullable', 'integer', 'exists:transaksi_obats,id'],
        ]);

        Pendaftaran::where('id', $validatedData['id'])->update($validatedData);

        return redirect()->back()->with('success', 'Input Pemeriksaan Success!');
    }

    public function update(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validatedData = $request->validate([
            'tglDaftar' => ['required', 'date'],
            'keluhan' => ['nullable', 'string'],
            'kunjSakit' => ['nullable', 'string'],
            'sistole' => ['nullable', 'numeric'],
            'diastole' => ['nullable', 'numeric'],
            'beratBadan' => ['nullable', 'numeric'],
            'tinggiBadan' => ['nullable', 'numeric'],
            'respRate' => ['nullable', 'numeric'],
            'lingkarPerut' => ['nullable', 'numeric'],
            'heartRate' => ['nullable', 'numeric'],
            'rujukBalik' => ['nullable', 'integer'],
            'created_by' => ['nullable', 'integer'],
            'updated_by' => ['nullable', 'integer'],
            'deleted_at' => ['nullable'],
            'deleted_by' => ['nullable', 'integer'],
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'practitioner_id' => ['required', 'integer', 'exists:practitioners,id'],
            'tkp_id' => ['required', 'integer', 'exists:tkps,id'],
            'diagnosa' => ['nullable', 'string'],
            'tindakan_id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'transaksi_obat_id' => ['nullable', 'integer', 'exists:transaksi_obats,id'],
        ]);

        $pendaftaran->update($validatedData);

        return redirect()->route('antrian.index')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->delete();

        return redirect()->route('antrian.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
