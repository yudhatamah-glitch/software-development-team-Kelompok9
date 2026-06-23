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
            Edit Kamar
        </h1>

        <p style="font-size:13px;color:#9ca3af">
            Ubah informasi kamar
        </p>
    </div>


    <div class="form-card">

        <form
            method="POST"
            action="{{ route('admin.kamar.update',$kamar->id) }}"
            enctype="multipart/form-data"
            class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Nomor kamar --}}
            <div>

                <label class="field-label">
                    Nomor Kamar
                </label>

                <input
                    type="text"
                    name="nomor_kamar"
                    value="{{ $kamar->nomor_kamar }}"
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
                    value="{{ $kamar->harga }}"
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

                    <option value="kosong"
                        {{ $kamar->status=='kosong' ? 'selected' : '' }}>
                        Kosong
                    </option>

                    <option value="terisi"
                        {{ $kamar->status=='terisi' ? 'selected' : '' }}>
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
                        value="{{ $kamar->panjang }}"
                        placeholder="Panjang"
                        class="field-input">

                    <input
                        type="number"
                        step="0.01"
                        name="lebar"
                        value="{{ $kamar->lebar }}"
                        placeholder="Lebar"
                        class="field-input">

                    <input
                        type="number"
                        step="0.01"
                        name="tinggi"
                        value="{{ $kamar->tinggi }}"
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
                    class="field-input">{{ $kamar->deskripsi }}</textarea>

            </div>


            {{-- FOTO LAMA --}}
            <div>

                <label class="field-label">
                    Foto Saat Ini
                </label>

                <div
                    id="fotoLamaContainer"
                    class="flex flex-wrap gap-4 mt-3">

                    @forelse($kamar->fotos as $foto)

                        <div
                            class="relative foto-item"
                            data-id="{{ $foto->id }}">

                            <img
                                src="{{ asset('storage/'.$foto->foto) }}"
                                class="w-36 h-28 object-cover rounded-2xl border">

                            <button
                                type="button"
                                onclick="hapusFotoLama(this,{{ $foto->id }})"
                                class="absolute -top-2 -right-2 bg-red-500 text-white w-7 h-7 rounded-full">

                                ✕

                            </button>

                        </div>

                    @empty

                        <span class="text-gray-400">
                            Belum ada foto
                        </span>

                    @endforelse

                </div>

            </div>


            {{-- Upload foto baru --}}
            @include('components.upload-foto',[
                'label'=>'Tambah Foto Baru',
                'inputId'=>'fotoInputEdit',
                'previewId'=>'previewEdit',
                'filesVar'=>'selectedFilesEdit',
                'unique'=>'Edit',
                'fotos'=>$kamar->fotos
            ])


            {{-- Barang --}}
            @include('components.upload-barang')


            {{-- Tombol --}}
            @include('components.button')


            <div id="hapusFotoContainer"></div>

        </form>

    </div>

</div>



<script>

function hapusFotoLama(button,id)
{
    button.closest('.foto-item').remove();

    let input =
        document.createElement('input');

    input.type='hidden';

    input.name='hapus_foto[]';

    input.value=id;

    document
        .getElementById('hapusFotoContainer')
        .appendChild(input);

    let container =
        document.getElementById('fotoLamaContainer');

    if(container.querySelectorAll('.foto-item').length===0)
    {
        container.innerHTML =
            '<span class="text-gray-400">Belum ada foto</span>';
    }
}

</script>

@endsection