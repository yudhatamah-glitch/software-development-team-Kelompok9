<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penghuni_id')->constrained('penghuni')->cascadeOnDelete();

            $table->integer('bulan');
            $table->integer('tahun');

            $table->integer('tagihan');
            $table->integer('dibayar')->default(0);

            $table->enum('status',['belum','cicil','lunas'])->default('belum');

            $table->date('tanggal_bayar')->nullable();
            $table->date('jatuh_tempo')->nullable();

            $table->timestamps();

            $table->unique(['penghuni_id','bulan','tahun']);
        });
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
        ][$this->bulan];
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
