@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="page-wrap fade-up">

    {{-- HEADER --}}
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:24px;">

        <div>
            <h1 class="page-title">
                Manajemen Barang
            </h1>

            <p class="page-subtitle">
                Kelola inventaris dan laporan kerusakan barang
            </p>
        </div>

        <div style="display:flex;gap:10px;">

            <a href="{{ route('admin.barang.create') }}"
               class="btn-tambah">

                Tambah Barang

            </a>

            <a href="{{ route('admin.barang.laporan') }}"
               class="action-btn btn-edit">

                Riwayat Laporan Barang

            </a>

        </div>

    </div>



    {{-- ========================= --}}
    {{-- LAYER 1 --}}
    {{-- ========================= --}}

    <div class="card" style="margin-bottom:24px;">
        <div style="padding:22px;">

            <h3 style="
                font-size:16px;
                font-weight:700;
                color:#1e1b4b;
                margin-bottom:16px;
            ">
                Laporan Barang
            </h3>

            @if($laporanAktif == 0)

                <div style="
                    background:#ecfdf5;
                    color:#059669;
                    padding:18px;
                    border-radius:16px;
                ">

                    <div style="
                        font-size:15px;
                        font-weight:700;
                    ">
                        ✓ Tidak ada laporan barang
                    </div>

                    <div style="
                        font-size:13px;
                        color:#6b7280;
                        margin-top:4px;
                    ">
                        Semua barang dalam kondisi baik.
                    </div>

                </div>

            @else

                <div style="
                    background:#fef2f2;
                    color:#dc2626;
                    padding:18px;
                    border-radius:16px;
                ">

                    <div style="
                        font-size:15px;
                        font-weight:700;
                    ">
                        {{ $laporanAktif }} laporan aktif
                    </div>

                    <div style="
                        font-size:13px;
                        color:#6b7280;
                        margin-top:4px;
                    ">
                        Ada barang yang memerlukan perhatian.
                    </div>

                </div>

            @endif

        </div>
    </div>



    {{-- ========================= --}}
    {{-- LAYER 2 --}}
    {{-- ========================= --}}

    <div class="card" style="margin-bottom:22px;">

        <div style="padding:22px;">

            <h3 style="font-size:16px;font-weight:700;margin-bottom:18px;">
                Barang Per Kamar
            </h3>

            @forelse($barangKamar as $kamarId => $items)

                <details style="margin-bottom:12px;">

                    <summary style="
                        cursor:pointer;
                        font-weight:700;
                        color:#4f46e5;
                        padding:10px;
                        background:#eef2ff;
                        border-radius:10px;
                    ">

                        🏠 Kamar {{ $items->first()->kamar->nomor_kamar }}
                        ({{ $items->count() }} barang)

                    </summary>


                    <div style="padding:12px; display:grid; gap:10px;">

                        @foreach($items as $barang)

                            <div style="
                                display:flex;
                                gap:12px;
                                align-items:center;
                                padding:10px;
                                border:1px solid #e5e7eb;
                                border-radius:12px;
                            ">

                                {{-- FOTO --}}
                                <div>
                                    @if($barang->foto_barang)
                                        <img src="{{ asset('storage/'.$barang->foto_barang) }}"
                                            width="60"
                                            style="border-radius:10px;">
                                    @else
                                        <div style="width:60px;height:60px;background:#f3f4f6;border-radius:10px;"></div>
                                    @endif
                                </div>

                                {{-- INFO --}}
                                <div style="flex:1;">

                                    <div style="font-weight:700;color:#1e1b4b;">
                                        {{ $barang->nama_barang }}
                                    </div>

                                    <div style="font-size:12px;color:#6b7280;">
                                        {{ $barang->keterangan ?? '-' }}
                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                </details>

            @empty

                <div style="color:#9ca3af;text-align:center;padding:20px;">
                    Tidak ada barang kamar
                </div>

            @endforelse

        </div>

    </div>



    {{-- ========================= --}}
    {{-- LAYER 3 --}}
    {{-- ========================= --}}

    <div class="card">

        <div style="padding:22px;">

            <h3 style="font-size:16px;font-weight:700;margin-bottom:18px;">
                Barang Umum
            </h3>

            <details>

                <summary style="
                    cursor:pointer;
                    font-weight:700;
                    color:#4f46e5;
                    padding:10px;
                    background:#eef2ff;
                    border-radius:10px;
                ">
                    📦 Barang Umum ({{ $barangUmum->count() }})
                </summary>

                <div style="padding:12px; display:grid; gap:10px;">

                    @forelse($barangUmum as $barang)

                        <div style="
                            display:flex;
                            gap:12px;
                            align-items:center;
                            padding:10px;
                            border:1px solid #e5e7eb;
                            border-radius:12px;
                        ">

                            {{-- FOTO --}}
                            @if($barang->foto_barang)
                                <img src="{{ asset('storage/'.$barang->foto_barang) }}"
                                    width="60"
                                    style="border-radius:10px;">
                            @else
                                <div style="width:60px;height:60px;background:#f3f4f6;border-radius:10px;"></div>
                            @endif

                            <div>
                                <div style="font-weight:700;">
                                    {{ $barang->nama_barang }}
                                </div>

                                <div style="font-size:12px;color:#6b7280;">
                                    {{ $barang->lokasi ?? '-' }}
                                </div>
                            </div>

                        </div>

                    @empty

                        <div style="color:#9ca3af;">
                            Tidak ada barang umum
                        </div>

                    @endforelse

                </div>

            </details>

        </div>

    </div>

</div>

@endsection