<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Membuat tagihan bulan ini
    |--------------------------------------------------------------------------
    */
    public function createBulanIni()
    {
        $user = Auth::user();

        $penghuni = Penghuni::with('kamar')
            ->findOrFail($user->penghuni_id);

        $now = Carbon::now();

        // cek apakah sudah ada pembayaran bulan ini
        $exists = Pembayaran::where('penghuni_id', $penghuni->id)
            ->where('bulan', $now->month)
            ->where('tahun', $now->year)
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'Pembayaran bulan ini sudah dibuat'
            );
        }

        Pembayaran::create([
            'penghuni_id' => $penghuni->id,
            'bulan'       => $now->month,
            'tahun'       => $now->year,
            'tagihan'     => $penghuni->kamar->harga ?? 0,
            'dibayar'     => 0,
            'status'      => 'belum',
            'jatuh_tempo' => $now->copy()->endOfMonth(),
        ]);

        return back()->with(
            'success',
            'Pembayaran bulan ini berhasil dibuat'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Halaman pembayaran
    |--------------------------------------------------------------------------
    */
    public function formBayar($id)
    {
        $user = Auth::user();

        $penghuni = Penghuni::findOrFail($user->penghuni_id);

        $pembayaran = Pembayaran::where('id', $id)
            ->where('penghuni_id', $penghuni->id)
            ->firstOrFail();

        return view('penghuni.pembayaran.bayar', compact('pembayaran', 'penghuni'));
    }


    /*
    |--------------------------------------------------------------------------
    | Proses pembayaran
    |--------------------------------------------------------------------------
    */
    public function storeBayar(Request $request, $id)
    {
        $user = Auth::user();

        $penghuni = Penghuni::findOrFail($user->penghuni_id);

        $pembayaran = Pembayaran::where('id', $id)
            ->where('penghuni_id', $penghuni->id)
            ->firstOrFail();

        $pembayaran->dibayar = $pembayaran->tagihan;
        $pembayaran->status = 'lunas';
        $pembayaran->tanggal_bayar = now();
        $pembayaran->save();

        return redirect()
            ->route('penghuni.dashboard')
            ->with('success', 'Pembayaran berhasil');
    }
}