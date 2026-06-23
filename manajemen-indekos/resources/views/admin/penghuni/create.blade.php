@extends('layouts.admin')

@section('content')

<div class="ml-8 mt-1 p-2">

    <h1 class="text-3xl font-bold mb-6">
        Tambah Penghuni
    </h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.penghuni.store') }}"
          method="POST"
          class="bg-white p-6 rounded-2xl shadow max-w-lg">

        @csrf

        {{-- Nama --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Nama
            </label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                class="w-full border p-2 rounded-lg"
                required>
        </div>

        {{-- Nomor HP --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium">
                No HP
            </label>

            <input
                type="text"
                name="no_hp"
                value="{{ old('no_hp') }}"
                class="w-full border p-2 rounded-lg"
                required>
        </div>

        {{-- Kamar --}}
        <div class="mb-6">
            <label class="block mb-2 font-medium">
                Kamar
            </label>

            <select
                name="kamar_id"
                class="w-full border p-2 rounded-lg"
                required>

                <option value="">
                    -- Pilih Kamar --
                </option>

                @forelse($kamars as $kamar)
                    <option
                        value="{{ $kamar->id }}"
                        {{ old('kamar_id') == $kamar->id ? 'selected' : '' }}>

                        Kamar {{ $kamar->nomor_kamar }}
                        - Rp {{ number_format($kamar->harga,0,',','.') }}

                    </option>
                @empty
                    <option disabled>
                        Tidak ada kamar tersedia
                    </option>
                @endforelse

            </select>
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                Simpan

            </button>

            <a href="{{ route('admin.penghuni.index') }}"
               class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection