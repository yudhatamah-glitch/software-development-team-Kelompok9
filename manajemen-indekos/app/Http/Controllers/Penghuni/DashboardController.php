<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\Barang;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\LaporanBarang;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // ambil data penghuni dari relasi user
        $penghuni = Penghuni::with('kamar')
            ->where('id', $user->penghuni_id)
            ->first();

        if (!$penghuni) {
            abort(404, 'Data penghuni tidak ditemukan');
        }

        // barang di kamar penghuni
        $barangKamar = Barang::where('kamar_id', $penghuni->kamar_id)->get();

        // pembayaran terakhir
        $pembayaranTerakhir = Pembayaran::where('penghuni_id', $penghuni->id)
            ->latest()
            ->first();

        // =========================
        // LAPORAN BARANG AKTIF
        // =========================
        $laporanAktif = LaporanBarang::where('penghuni_id', $penghuni->id)
            ->where('status', 'rusak')
            ->latest()
            ->get();

        // =========================
        // RIWAYAT LAPORAN BARANG
        // =========================
        $laporanRiwayat = LaporanBarang::where('penghuni_id', $penghuni->id)
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('penghuni.dashboard', compact(
            'penghuni',
            'barangKamar',
            'pembayaranTerakhir',
            'laporanAktif',
            'laporanRiwayat'
        ));
    }
}