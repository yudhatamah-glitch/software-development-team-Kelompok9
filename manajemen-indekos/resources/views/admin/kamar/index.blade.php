@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="page-wrap fade-up">

    {{-- Header --}}
    <div
        style="
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            margin-bottom:22px;
            flex-wrap:wrap;
            gap:12px;
        "
    >

        <div>

            <h1 class="page-title">
                Data Kamar
            </h1>

            <p class="page-subtitle">
                Kelola data kamar kos
            </p>

        </div>


        <a
            href="{{ route('admin.kamar.create') }}"
            class="btn-tambah"
        >

            <svg
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                width="15"
                height="15"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2.5"
                    d="M12 4v16m8-8H4"
                />
            </svg>

            Tambah Kamar

        </a>

    </div>



    {{-- Search --}}
    @include('components.search-table',[
        'placeholder'=>'Cari nomor kamar...'
    ])


{{-- Table --}}
<div class="table-card">

    <table class="w-full">

        <thead>

        <tr>

            <th>No</th>

            <th>Nomor</th>

            <th>Harga</th>

            <th>Status</th>

            <th>Ukuran</th>

            <th>Foto</th>

            <th>Barang</th>

            <th>Aksi</th>

        </tr>

        </thead>


        <tbody class="table-body">

        @forelse($kamars as $kamar)

        <tr class="kamar-row"
            data-nomor="{{ strtolower($kamar->nomor_kamar) }}">
            <!-- NOMOR -->
            <td class="center" style="color:#9ca3af;font-size:12px;">
                {{ $loop->iteration }}
            </td>

            <!-- NO KAMAR -->
            <td>
                <span class="kamar-badge">
                    🏠 {{ $kamar->nomor_kamar }}
                </span>
            </td>

            <!-- HARGA KAMAR -->
            <td style="font-weight:600;color:#1e1b4b;">
                    Rp {{ number_format($kamar->harga,0,',','.') }}
            </td>


            <td>

                @if($kamar->status == 'kosong')

                    <span class="badge-kosong">

                        Tersedia

                    </span>

                @else

                    <span class="badge-terisi">

                        Terisi

                    </span>

                @endif

            </td>

            <!-- UKURAN KAMAR -->
            <td>

                <div style="font-weight:600;color:#1e1b4b;">
                    {{ $kamar->panjang }}
                    ×
                    {{ $kamar->lebar }}
                    ×
                    {{ $kamar->tinggi }}
                </div>

                <div
                    style="
                        font-size:11px;
                        color:#9ca3af;
                        margin-top:4px;
                    "
                >
                    Panjang × Lebar × Tinggi
                </div>

            </td>


            {{-- FOTO --}}
            <td>

                @if($kamar->fotos->count())

                    <img
                        src="{{ asset('storage/'.$kamar->fotos->first()->foto) }}"
                        class="w-24 h-20 object-cover rounded-xl border">

                    <div
                        style="
                            margin-top:8px;
                            display:inline-flex;
                            align-items:center;
                            gap:5px;
                            padding:4px 10px;
                            border-radius:999px;
                            background:rgba(99,102,241,.10);
                            color:#4f46e5;
                            font-size:11px;
                            font-weight:600;
                        "
                    >
                        📷 {{ $kamar->fotos->count() }} Foto
                    </div>

                @else

                    <span class="text-gray-400 text-sm">

                        Tidak ada

                    </span>

                @endif

            </td>


            {{-- BARANG --}}
            <td>

                <details>

                    <summary
                        class="text-indigo-600 cursor-pointer">

                        Lihat Barang

                    </summary>

                    <div class="mt-2 text-sm space-y-1">

                        @forelse($kamar->barang as $barang)

                            <div>

                                • {{ $barang->nama_barang }}

                            </div>

                        @empty

                            <div class="text-gray-400">

                                Tidak ada barang

                            </div>

                        @endforelse

                    </div>

                </details>

            </td>


            {{-- AKSI --}}
            <td>

                <div
                    style="
                        display:flex;
                        gap:6px;
                        justify-content:left;
                    "
                >

                    <a
                        href="{{ route('admin.kamar.edit',$kamar->id) }}"
                        class="action-btn btn-edit"
                    >
                        Edit
                    </a>


                    <form
                        action="{{ route('admin.kamar.destroy',$kamar->id) }}"
                        method="POST"
                    >

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('Yakin hapus kamar ini?')"
                            class="action-btn btn-hapus"
                        >
                            Hapus
                        </button>

                    </form>

                </div>

            </td>

        </tr>

        @empty

        <tr>

            <td
                colspan="8"
                class="text-center py-8 text-gray-400">

                Belum ada data kamar

            </td>

            

        </tr>

        @endforelse

        </tbody>

    </table>

    {{-- Empty search --}}
    @include('components.empty-search',[
        'title'=>'Kamar tidak ditemukan',
        'subtitle'=>'Tidak ada kamar yang sesuai'
    ])

</div>


</div>

<script>
function filterTabel() {

    var keyword = document.getElementById('searchInput')
                    .value.toLowerCase();

    var rows = document.querySelectorAll('.kamar-row');

    var visible = 0;

    rows.forEach(function(row) {

        var nomor = row.getAttribute('data-nomor') || '';

        var show = nomor.includes(keyword);

        row.style.display = show ? '' : 'none';

        if(show) visible++;
    });

    document.getElementById('emptySearch').style.display =
        visible === 0 ? 'block' : 'none';
}
</script>

@endsection
