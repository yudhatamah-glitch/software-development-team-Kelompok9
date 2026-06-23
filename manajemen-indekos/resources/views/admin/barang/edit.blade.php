@extends('layouts.admin')

@section('content')

<div class="page-wrap fade-up">

    {{-- Header --}}
    <div style="margin-bottom:24px;">
        <h1 class="page-title">
            Edit Barang
        </h1>

        <p class="page-subtitle">
            Perbarui data inventaris indekos
        </p>
    </div>


    <div class="card">

        <form action="{{ route('admin.barang.update', $barang->id) }}"
              method="POST"
              enctype="multipart/form-data"
              style="padding:28px;">

            @csrf
            @method('PUT')


            {{-- Nama Barang --}}
            <div style="margin-bottom:22px;">

                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">
                    Nama Barang
                </label>

                <input type="text"
                       name="nama_barang"
                       class="search-input"
                       style="width:100%;"
                       value="{{ old('nama_barang', $barang->nama_barang) }}"
                       required>

            </div>


            {{-- Kamar --}}
            <div style="margin-bottom:22px;">

                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">
                    Kamar (opsional)
                </label>

                <select name="kamar_id"
                        class="search-input"
                        style="width:100%;">

                    <option value=""
                        {{ is_null($barang->kamar_id) ? 'selected' : '' }}>
                        Barang umum
                    </option>

                    @foreach($kamars as $kamar)

                        <option value="{{ $kamar->id }}"
                            {{ $barang->kamar_id == $kamar->id ? 'selected' : '' }}>
                            Kamar {{ $kamar->nomor_kamar }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Lokasi --}}
            <div style="margin-bottom:22px;">

                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">
                    Lokasi
                </label>

                <input type="text"
                       name="lokasi"
                       class="search-input"
                       style="width:100%;"
                       value="{{ old('lokasi', $barang->lokasi) }}"
                       placeholder="Gudang, Dapur, Teras, dll">

            </div>


            {{-- Foto --}}
            <div style="margin-bottom:22px;">

                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">
                    Foto Barang
                </label>

                {{-- preview foto lama --}}
                @if($barang->foto_barang)
                    <div style="margin-bottom:10px;">
                        <img src="{{ asset('storage/'.$barang->foto_barang) }}"
                             width="100"
                             style="border-radius:12px;">
                    </div>
                @endif

                <input type="file"
                       name="foto_barang"
                       accept="image/*">

                <div style="font-size:12px;color:#6b7280;margin-top:6px;">
                    Kosongkan jika tidak ingin mengganti foto
                </div>

            </div>


            {{-- Keterangan --}}
            <div style="margin-bottom:28px;">

                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:8px;">
                    Keterangan
                </label>

                <textarea name="keterangan"
                          rows="4"
                          class="search-input"
                          style="width:100%;padding:14px;resize:none;">{{ old('keterangan', $barang->keterangan) }}</textarea>

            </div>


            {{-- Tombol --}}
            <div style="display:flex;gap:10px;">

                <a href="{{ route('admin.barang.index') }}"
                   class="action-btn btn-hapus">
                    Batal
                </a>

                <button type="submit"
                        class="btn-tambah">
                    Update Barang
                </button>

            </div>

        </form>

    </div>

</div>

@endsection