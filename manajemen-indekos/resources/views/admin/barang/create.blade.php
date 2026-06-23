
@extends('layouts.admin')

@section('content')

<div class="page-wrap fade-up">

    {{-- Header --}}
    <div style="margin-bottom:24px;">
        <h1 class="page-title">
            Tambah Barang
        </h1>

        <p class="page-subtitle">
            Tambahkan inventaris milik indekos
        </p>
    </div>


    <div class="card">

        <form action="{{ route('admin.barang.store') }}"
              method="POST"
              enctype="multipart/form-data"
              style="padding:28px;">

            @csrf


            {{-- Nama Barang --}}
            <div style="margin-bottom:22px;">

                <label style="
                    display:block;
                    font-size:13px;
                    font-weight:700;
                    margin-bottom:8px;
                ">
                    Nama Barang
                </label>

                <input
                    type="text"
                    name="nama_barang"
                    class="search-input"
                    style="width:100%;"
                    placeholder="Contoh: Kasur Spring Bed"
                    required>

            </div>


            {{-- Kamar --}}
            <div style="margin-bottom:22px;">

                <label style="
                    display:block;
                    font-size:13px;
                    font-weight:700;
                    margin-bottom:8px;
                ">
                    Kamar (opsional)
                </label>

                <select
                    name="kamar_id"
                    class="search-input"
                    style="width:100%;">

                    <option value="">
                        Barang umum
                    </option>

                    @foreach($kamars as $kamar)

                        <option value="{{ $kamar->id }}">
                            Kamar {{ $kamar->nomor_kamar }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Lokasi --}}
            <div style="margin-bottom:22px;">

                <label style="
                    display:block;
                    font-size:13px;
                    font-weight:700;
                    margin-bottom:8px;
                ">
                    Lokasi
                </label>

                <input
                    type="text"
                    name="lokasi"
                    class="search-input"
                    style="width:100%;"
                    placeholder="Gudang, Dapur, Teras, dll">

            </div>


            {{-- Foto --}}
            <div style="margin-bottom:22px;">

                <label style="
                    display:block;
                    font-size:13px;
                    font-weight:700;
                    margin-bottom:8px;
                ">
                    Foto Barang
                </label>

                <input
                    type="file"
                    name="foto_barang"
                    accept="image/*">

            </div>


            {{-- Keterangan --}}
            <div style="margin-bottom:28px;">

                <label style="
                    display:block;
                    font-size:13px;
                    font-weight:700;
                    margin-bottom:8px;
                ">
                    Keterangan
                </label>

                <textarea
                    name="keterangan"
                    rows="4"
                    class="search-input"
                    style="
                        width:100%;
                        padding:14px;
                        resize:none;
                    "
                    placeholder="Catatan tambahan..."></textarea>

            </div>


            {{-- Tombol --}}
            <div style="
                display:flex;
                gap:10px;
            ">

                <a href="{{ route('admin.barang.index') }}"
                   class="action-btn btn-hapus">

                    Batal

                </a>


                <button
                    type="submit"
                    class="btn-tambah">

                    Simpan Barang

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
