<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_barang', function (Blueprint $table) {

            $table->id();

            // barang yang dilaporkan
            $table->foreignId('barang_id')
                  ->constrained('barang')
                  ->cascadeOnDelete();

            // penghuni pelapor (boleh kosong)
            $table->foreignId('penghuni_id')
                  ->nullable()
                  ->constrained('penghuni')
                  ->nullOnDelete();

            // judul singkat
            $table->string('judul');

            // deskripsi kerusakan
            $table->text('deskripsi')
                  ->nullable();

            // status penanganan
            $table->enum('status',[
                'belum',
                'diproses',
                'selesai'
            ])->default('belum');

            // kapan dilaporkan
            $table->date('tanggal_lapor');

            // kapan selesai diperbaiki
            $table->date('tanggal_selesai')
                  ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_barang');
    }
};