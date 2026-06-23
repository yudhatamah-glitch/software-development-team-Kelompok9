<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\LaporanBarang;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // BARANG RUSAK
        // =========================
       $barangRusak = LaporanBarang::where('status', 'rusak')->count();

        // =========================
        // TOTAL PENGHUNI AKTIF
        // =========================
        $penghuni = Penghuni::where('status', 'aktif')->count();

        // =========================
        // BELUM LUNAS BULAN INI
        // =========================
        $belumLunas = Pembayaran::where('status', '!=', 'lunas')
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->count();

        // =========================
        // KEUNTUNGAN BULAN INI
        // =========================
        $keuntunganBulanIni = Pembayaran::where('status', 'lunas')
            ->where('bulan', now()->month)
            ->where('tahun', now()->year)
            ->sum('dibayar');

        return view('admin.dashboard', compact(
            'barangRusak',
            'penghuni',
            'belumLunas',
            'keuntunganBulanIni'
        ));
    }
}