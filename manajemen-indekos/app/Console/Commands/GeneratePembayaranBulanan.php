<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use Carbon\Carbon;

class GeneratePembayaranBulanan extends Command
{
    protected $signature = 'pembayaran:generate';
    protected $description = 'Generate pembayaran bulanan otomatis';

    public function handle()
    {
        $bulan = Carbon::now()->month;
        $tahun = Carbon::now()->year;

        $penghuni = Penghuni::with('kamar')
            ->where('status', 'aktif')
            ->get();

        foreach ($penghuni as $p) {

            // cek sudah ada atau belum
            $exists = Pembayaran::where('penghuni_id', $p->id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->exists();

            if (!$exists) {

                Pembayaran::create([
                    'penghuni_id' => $p->id,
                    'bulan'       => $bulan,
                    'tahun'       => $tahun,
                    'tagihan'     => $p->kamar->harga ?? 0,
                    'dibayar'     => 0,
                    'status'      => 'belum',
                    'jatuh_tempo' => Carbon::now()->endOfMonth(),
                ]);
            }
        }

        $this->info('Pembayaran bulan ini berhasil digenerate');
    }
}