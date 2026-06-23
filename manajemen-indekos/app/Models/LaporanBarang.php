<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanBarang extends Model
{
    protected $table = 'laporan_barang';

    protected $fillable = [
        'penghuni_id',
        'judul',
        'deskripsi',
        'foto',
        'status',
        'tanggal_lapor',
        'tanggal_selesai'
    ];

    protected $casts = [
        'tanggal_lapor' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // RELASI

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function penghuni()
    {
        return $this->belongsTo(Penghuni::class);
    }
}