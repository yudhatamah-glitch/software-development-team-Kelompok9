<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'penghuni_id',
        'bulan',
        'tahun',
        'tagihan',
        'dibayar',
        'status',
        'tanggal_bayar',
        'jatuh_tempo'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jatuh_tempo' => 'date',
    ];

    // RELASI
    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }

    // 🔥 Helper (opsional tapi bagus)
    public function getSisaAttribute()
    {
        return $this->tagihan - $this->dibayar;
    }

    public function isLunas()
    {
        return $this->dibayar >= $this->tagihan;
    }

    public function getNamaBulanAttribute()
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ][$this->bulan] ?? '-';
    }
}