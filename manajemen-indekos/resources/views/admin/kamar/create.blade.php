@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    font-family:'Plus Jakarta Sans',sans-serif;
}

.page-wrap{
    max-width:1000px;
    margin:auto;
    padding:28px;
}

.form-card{
    background:white;
    border-radius:20px;
    border:1px solid #e5e7eb;
    box-shadow:0 4px 24px rgba(99,102,241,.08);
    padding:30px;
}

.field-label{
    display:block;
    font-size:13px;
    font-weight:600;
    color:#374151;
    margin-bottom:8px;
}

.field-input{
    width:100%;
    padding:12px 14px;
    border-radius:12px;
    border:1.5px solid #e5e7eb;
    background:#f9fafb;
    outline:none;
}

.field-input:focus{
    border-color:#6366f1;
    background:white;
    box-shadow:0 0 0 3px rgba(99,102,241,.12);
}

</style>


<div class="page-wrap">

    <div style="margin-bottom:24px">
        <h1 style="font-size:22px;font-weight:800;color:#1e1b4b">
            Tambah Kamar
        </h1>

        <p style="font-size:13px;color:#9ca3af">
            Tambahkan kamar baru
        </p>
    </div>


    <div class="form-card">

        <form
            method="POST"
            action="{{ route('admin.kamar.store') }}"
            enctype="multipart/form-data"
            class="space-y-5">

            @csrf

            {{-- Nomor kamar --}}
            <div>

                <label class="field-label">
                    Nomor Kamar
                </label>

                <input
                    type="text"
                    name="nomor_kamar"
                    class="field-input">

            </div>


            {{-- Harga --}}
            <div>

                <label class="field-label">
                    Harga
                </label>

                <input
                    type="number"
                    name="harga"
                    class="field-input">

            </div>


            {{-- Status --}}
            <div>

                <label class="field-label">
                    Status
                </label>

                <select
                    name="status"
                    class="field-input">

                    <option value="kosong">
                        Kosong
                    </option>

                    <option value="terisi">
                        Terisi
                    </option>

                </select>

            </div>


            {{-- Ukuran --}}
            <div>

                <label class="field-label">
                    Ukuran Kamar
                </label>

                <div class="grid md:grid-cols-3 gap-4">

                    <input
                        type="number"
                        step="0.01"
                        name="panjang"
                        placeholder="Panjang"
                        class="field-input">

                    <input
                        type="number"
                        step="0.01"
                        name="lebar"
                        placeholder="Lebar"
                        class="field-input">

                    <input
                        type="number"
                        step="0.01"
                        name="tinggi"
                        placeholder="Tinggi"
                        class="field-input">

                </div>

            </div>


            {{-- Deskripsi --}}
            <div>

                <label class="field-label">
                    Deskripsi
                </label>

                <textarea
                    rows="4"
                    name="deskripsi"
                    class="field-input"></textarea>

            </div>


            {{-- FOTO --}}
            @include('components.upload-foto',[
                'label'=>'Foto Kamar',
                'inputId'=>'fotoInputCreate',
                'previewId'=>'previewCreate',
                'filesVar'=>'selectedFilesCreate',
                'unique'=>'Create'
            ])


            {{-- BARANG --}}
            @include('components.upload-barang')


            {{-- BUTTON --}}
            @include('components.button')

        </form>

    </div>

</div>

@endsection