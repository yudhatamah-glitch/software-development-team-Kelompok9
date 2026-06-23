<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil daftar kamar yang tersedia beserta foto-fotonya
        $kamar = Kamar::with('fotos')
            ->where('status', 'kosong')
            ->get();

        // Hitung jumlah kamar yang tersedia
        $jumlahKamarTersedia = Kamar::where('status', 'kosong')->count();

        // Hitung jumlah penghuni aktif
        $jumlahPenghuni = Penghuni::whereHas('kamar', function ($query) {
            $query->where('status', 'terisi');
        })->count();

        // Kirim semua data ke view
        return view('welcome', compact(
            'kamar',
            'jumlahKamarTersedia',
            'jumlahPenghuni'
        ));
    }
}