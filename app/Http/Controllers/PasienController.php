<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Kecamatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(): View
    {
        $pasiens = Pasien::with('kecamatan')->orderByDesc('id')->get();
        return view('dashboard.petugas_pendaftaran.pasien.index', compact('pasiens'));
    }

    public function create(): View
    {
        $latestPasien = Pasien::orderBy('nomorRm', 'desc')->first();
        $nomorRm = $latestPasien ? str_pad($latestPasien->nomorRm + 1, 7, '0', STR_PAD_LEFT) : '20240001';
        $kecamatans = Kecamatan::with('kecamatan')->get();

        return view('dashboard.petugas_pendaftaran.pasien.create', compact('nomorRm', 'kecamatans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nomorRm' => ['required', 'integer'],
            'noKartu' => ['required', 'string'],
            'nama' => ['required', 'string'],
            'sex' => ['required', 'string', 'max:1', 'in:L,P'],
            'tglLahir' => ['required', 'date'],
            'jnsPeserta' => ['required', 'integer', 'in:1,2'],
            'golDarah' => ['required', 'string', 'in:A,B,AB,O,Tidak Tahu'],
            'noHp' => ['required', 'string'],
            'noKtp' => ['required', 'string'],
            'pstProl' => ['required', 'boolean'],
            'pstPrb' => ['required', 'boolean'],
            'aktif' => ['required', 'boolean'],
            'ketAktif' => ['required', 'boolean'],
            'alamat' => ['required', 'string'],
            'KD_KECAMATAN' => ['required', 'exists:kecamatans,KD_KECAMATAN'],
            'created_by' => ['nullable', 'integer'],
            'updated_by' => ['nullable', 'integer'],
            'deleted_at' => ['nullable'],
            'deleted_by' => ['nullable', 'integer'],
        ]);

        Pasien::create($validatedData);

        return redirect()->route('pasien.index')->with('success', 'Create Pasien Successfully!');
    }

    public function edit(Pasien $pasien): View
    {
        $kecamatans = Kecamatan::with('kecamatan')->get();
        return view('dashboard.petugas_pendaftaran.pasien.update', compact('pasien', 'kecamatans'));
    }

    public function update(Request $request, Pasien $pasien): RedirectResponse
    {
        // dd($request->all());
        $validatedData = $request->validate([
            'nomorRm' => ['nullable', 'string', 'max:10'],
            'nama' => ['required', 'string', 'max:255'],
            'sex' => ['required', 'string', 'in:L,P'],
            'tglLahir' => ['required', 'date'],
            'golDarah' => ['nullable', 'string', 'in:A,B,AB,O,Tidak Tahu'],
            'noKtp' => ['required', 'string', 'max:16'],
            'noHp' => ['nullable', 'string', 'max:15'],
            'jnsPeserta' => ['required', 'in:1,2'],
            'noKartu' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'KD_KECAMATAN' => ['required', 'exists:kecamatans,KD_KECAMATAN'],
            'pstProl' => ['required', 'boolean'],
            'pstPrb' => ['required', 'boolean'],
            'aktif' => ['required', 'boolean'],
            'ketAktif' => ['required', 'boolean'],
        ]);

        $pasien->update($validatedData);

        return redirect()->route('.pasien.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Delete Pasien Successfully!');
    }
}
