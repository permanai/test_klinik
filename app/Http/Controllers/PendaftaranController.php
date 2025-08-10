<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Practitioner;
use App\Models\Tindakan;
use App\Models\Transaksi_Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $pendaftarans = Pendaftaran::with('pasien', 'poli', 'practitioner', 'tindakan', 'transaksi_obat')
            ->orderBy('tglDaftar')
            ->get();

        $polis = Poli::orderBy('namaPoli')->get();
        $pasiens = Pasien::orderBy('nama')->get();
        $practitioners = Practitioner::orderBy('namaPractitioner')->get();
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();
        $transaksiObats = Transaksi_Obat::orderBy('id')->get();

        return view('dashboard.petugas_pendaftaran.index', compact(
            'pendaftarans',
            'polis',
            'pasiens',
            'practitioners',
            'tindakans',
            'transaksiObats'
        ));
    }

    public function create(): View
    {
        $polis = Poli::orderBy('namaPoli')->get();
        $pasiens = Pasien::orderBy('nama')->get();
        $practitioners = Practitioner::orderBy('namaPractitioner')->get();
        $tindakans = Tindakan::orderBy('nama_tindakan')->get();
        $transaksiObats = Transaksi_Obat::orderBy('id')->get();

        return view('dashboard.petugas_pendaftaran.pasien.create', compact(
            'polis',
            'pasiens',
            'practitioners',
            'tindakans',
            'transaksiObats'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'tglDaftar' => ['required', 'date'],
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
            'rujukBalik' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer'],
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'practitioner_id' => ['required', 'integer', 'exists:practitioners,id'],
            'tkp_id' => ['required', 'integer', 'exists:tkps,id'],
            'subyektif' => ['nullable', 'string'],
            'assesment' => ['nullable', 'string'],
            'instruksi' => ['nullable', 'string'],
            'obyektif' => ['nullable', 'string'],
            'plan' => ['nullable', 'string'],
            'evaluasi' => ['nullable', 'string'],
            'diagnosa' => ['nullable', 'string'],
            'tindakan_id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'transaksi_obat_id' => ['nullable', 'integer', 'exists:transaksi_obats,id'],
        ]);

        $lastPendaftaran = Pendaftaran::latest('id')->first();
        $lastNumber = 0;

        if ($lastPendaftaran && preg_match('/A-(\d+)/', $lastPendaftaran->noAntrian, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $newNumber = $lastNumber + 1;
        $validatedData['noAntrian'] = 'A-' . str_pad($newNumber, 2, '0', STR_PAD_LEFT);
        Pendaftaran::create($validatedData);

        return redirect()->route('kunjungan.index')->with('success', 'Create Kunjungan Successfully!');
    }

    public function update(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validatedData = $request->validate([
            'tglDaftar' => ['required', 'date'],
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
            'rujukBalik' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer'],
            'pasien_id' => ['required', 'integer', 'exists:pasiens,id'],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'practitioner_id' => ['required', 'integer', 'exists:practitioners,id'],
            'tkp_id' => ['required', 'integer', 'exists:tkps,id'],
            'subyektif' => ['nullable', 'string'],
            'assesment' => ['nullable', 'string'],
            'instruksi' => ['nullable', 'string'],
            'obyektif' => ['nullable', 'string'],
            'plan' => ['nullable', 'string'],
            'evaluasi' => ['nullable', 'string'],
            'diagnosa' => ['nullable', 'string'],
            'tindakan_id' => ['nullable', 'integer', 'exists:tindakans,id'],
            'transaksi_obat_id' => ['nullable', 'integer', 'exists:transaksi_obats,id'],
        ]);

        $pendaftaran->update($validatedData);

        return redirect()->route('kunjungan.index')->with('success', 'Update Kunjungan Successfully!');
    }

    public function destroy(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->delete();

        return redirect()->route('kunjungan.index')->with('success', 'Delete Kunjungan Successfully!');
    }

    public function riwayat(): View
    {
        $pendaftarans = Pendaftaran::with('pasien', 'poli', 'practitioner')
            ->where('status', 1)
            ->orderByDesc('tglDaftar')
            ->get();

        return view('dashboard.petugas_pendaftaran.riwayat_kunjungan_index', compact('pendaftarans'));
    }
    
}
