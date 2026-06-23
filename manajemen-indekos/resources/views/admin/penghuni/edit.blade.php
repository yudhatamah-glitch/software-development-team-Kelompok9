@extends('layouts.admin')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg p-8">

    <h1 class="text-2xl font-bold text-indigo-900 mb-6">
        Edit Penghuni
    </h1>

    @if ($errors->any())
        <div class="mb-5 p-4 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.penghuni.update', $penghuni->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-5">
            <label class="block font-semibold mb-2">
                Nama Penghuni
            </label>

            <input
                type="text"
                name="nama"
                value="{{ old('nama', $penghuni->nama) }}"
                class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        {{-- Nomor HP --}}
        <div class="mb-5">
            <label class="block font-semibold mb-2">
                Nomor HP
            </label>

            <input
                type="text"
                name="no_hp"
                value="{{ old('no_hp', $penghuni->no_hp) }}"
                class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>
        </div>

        {{-- Tombol --}}
        <div class="flex gap-3">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                Simpan Perubahan

            </button>

            <a href="{{ route('admin.penghuni.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection