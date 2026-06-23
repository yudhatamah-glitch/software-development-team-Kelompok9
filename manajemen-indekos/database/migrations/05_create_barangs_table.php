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
        Schema::create('barang', function (Blueprint $table) {

            $table->id();

            $table->foreignId('kamar_id')
                    ->nullable()
                    ->constrained('kamar')
                    ->nullOnDelete();

            $table->string('nama_barang');

            $table->string('lokasi')
                    ->nullable();

            $table->string('foto_barang')
                    ->nullable();

            $table->text('keterangan')
                  ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};