<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kamar_id',
        'nama_barang',
        'lokasi',
        'foto_barang',
        'keterangan'
    ];

    // RELASI
    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function laporanBarang()
    {
        return $this->hasMany(LaporanBarang::class);
    }
}