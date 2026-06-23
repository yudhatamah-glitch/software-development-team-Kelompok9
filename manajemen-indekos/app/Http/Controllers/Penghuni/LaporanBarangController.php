<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\LaporanBarang;
use App\Models\Barang;

class LaporanBarangController extends Controller
{
    // FORM LAPOR
    public function create()
    {
        $user = Auth::user();

        $barang = Barang::where('kamar_id', $user->penghuni_id)
            ->orWhereNull('kamar_id')
            ->get();

        return view('penghuni.laporbarang', compact('barang'));
    }

    // SIMPAN LAPORAN
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required',
            'deskripsi' => 'nullable'
        ]);

        LaporanBarang::create([
            'barang_id' => $request->barang_id,
            'penghuni_id' => Auth::user()->penghuni_id,
            'deskripsi' => $request->deskripsi,
            'status' => 'aktif'
        ]);

        return redirect()->route('penghuni.dashboard');
    }

    // MARK SELESAI (BARANG SUDAH DIPERBAIKI)
    public function selesai($id)
    {
        $laporan = LaporanBarang::findOrFail($id);

        $laporan->update([
            'status' => 'selesai'
        ]);

        return back();
    }

    // RIWAYAT
    public function riwayat()
    {
        $user = Auth::user();

        $riwayat = LaporanBarang::where('penghuni_id', $user->penghuni_id)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('penghuni.laporan-riwayat', compact('riwayat'));
    }
}