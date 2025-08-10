<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use App\Models\Transaksi_obat;
use Illuminate\Support\Facades\Log;
use App\Models\Pasien;      // Jika perlu data pasien
use App\Models\Tindakan;    // Jika perlu data tindakan

class TransaksiObatController extends Controller
{
    /**
     * Tampilkan form tambah transaksi obat
     */
    public function create()
    {
        $pasiens = Pasien::all();
        $obats = Obat::all();
        return view('transaksi_obat.create', compact('obats', 'pasiens'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'obat_id' => 'required|exists:obats,id',
                'qty' => 'required|integer|min:1',
            ]);

            $pasien = Pasien::first();  // ambil pasien pertama tanpa filter apapun
            $pasienId = $pasien ? $pasien->id : null;

            $obat = Obat::findOrFail($request->obat_id);
            $harga = $obat->harga ?? 0;
            $qty = $request->qty;
            $tagihan = $harga * $qty;

            Transaksi_obat::create([
                'pasien_id' => $pasienId,
                'obat_id' => $request->obat_id,
                'tindakan_id' => $request->tindakan_id ?? null,
                'qty' => $qty,
                'tagihan' => $tagihan,
                'status' => 'pending',
            ]);

            return response()->json(['message' => 'Transaksi obat berhasil disimpan']);
        } catch (\Exception $e) {
            Log::error('Error simpan transaksi obat: ' . $e->getMessage());
            return response()->json(['error' => 'Terjadi kesalahan server'], 500);
        }
    }

    public function index()
    {
        $transaksiObats = Transaksi_obat::with('obat', 'pasien', 'tindakan')->get();
        $obats = Obat::all();
        return view('dashboard.kasir.index', compact('transaksiObats', 'obats'));
    }
}
