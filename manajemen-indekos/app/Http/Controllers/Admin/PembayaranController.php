<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    public function index()
    {
        // Data pembayaran + relasi penghuni dan kamar
        $pembayarans = Pembayaran::with('penghuni.kamar')
            ->latest()
            ->get();

        // Statistik
        $totalPembayaran = Pembayaran::sum('dibayar');

        $totalLunas = Pembayaran::where('status', 'lunas')
            ->count();

        $totalBelumBayar = Pembayaran::where('status', '!=', 'lunas')
            ->count();

        // Tahun yang tersedia pada database
        $tahunPembayaran = Pembayaran::select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');

        // Tahun sekarang dan bulan sekarang
        $currentYear = now()->year;
        $currentMonth = now()->month;

        // Nama bulan Indonesia
        $namaBulan = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return view('admin.pembayaran.index', [
            'pembayarans'      => $pembayarans,
            'totalPembayaran'  => $totalPembayaran,
            'totalLunas'       => $totalLunas,
            'totalBelumBayar'  => $totalBelumBayar,
            'tahunPembayaran'  => $tahunPembayaran,
            'currentYear'      => $currentYear,
            'currentMonth'     => $currentMonth,
            'namaBulan'        => $namaBulan,
        ]);
    }

    public function create()
    {
        $penghunis = Penghuni::with('kamar')
            ->orderBy('nama')
            ->get();

        return view('admin.tambah_pembayaran', compact('penghunis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penghuni_id' => 'required|exists:penghuni,id',
            'bulan'       => 'required|integer|min:1|max:12',
            'tahun'       => 'required|integer',
            'tagihan'     => 'required|numeric|min:0',
            'dibayar'     => 'required|numeric|min:0',
            'jatuh_tempo' => 'nullable|date',
        ]);

        // Tentukan status otomatis
        if ($request->dibayar >= $request->tagihan) {
            $status = 'lunas';
        } elseif ($request->dibayar > 0) {
            $status = 'cicil';
        } else {
            $status = 'belum';
        }

        Pembayaran::create([
            'penghuni_id'   => $request->penghuni_id,
            'bulan'         => $request->bulan,
            'tahun'         => $request->tahun,
            'tagihan'       => $request->tagihan,
            'dibayar'       => $request->dibayar,
            'status'        => $status,
            'tanggal_bayar' => $request->dibayar > 0 ? now() : null,
            'jatuh_tempo'   => $request->jatuh_tempo,
        ]);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan.');
    }
}