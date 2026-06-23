@extends('layouts.app')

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

    <div class="card" style="margin-bottom:22px;">

        <div style="padding:20px 24px;">

            <h3 style="font-size:16px;font-weight:700;color:#1e1b4b;margin-bottom:15px;">
                Laporan Barang
            </h3>

            @if($laporanRusak->count())

                <div style="
                    background:rgba(239,68,68,.08);
                    border:1px solid rgba(239,68,68,.15);
                    border-radius:16px;
                    padding:20px;
                ">

                    <div style="font-size:15px;font-weight:700;color:#dc2626;">
                        {{ $laporanRusak->count() }} laporan belum ditangani
                    </div>

                    <div style="font-size:13px;color:#6b7280;margin-top:6px;">
                        Ada barang yang perlu diperiksa.
                    </div>

                </div>

            @else

                <div style="
                    background:rgba(16,185,129,.08);
                    border:1px solid rgba(16,185,129,.15);
                    border-radius:16px;
                    padding:20px;
                ">

                    <div style="font-size:15px;font-weight:700;color:#059669;">
                        ✓ Tidak ada laporan barang
                    </div>

                    <div style="font-size:13px;color:#6b7280;margin-top:6px;">
                        Semua barang dalam kondisi baik.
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

            <h3 style="font-size:16px;font-weight:700;color:#1e1b4b;margin-bottom:18px;">
                Barang Per Kamar
            </h3>

            <table>

                <thead>

                <tr>

                    <th>Barang</th>

                    <th>Kamar</th>

                    <th>Jumlah</th>

                    <th>Kondisi</th>

                </tr>

                </thead>

                <tbody>

                @forelse($barangKamar as $barang)

                <tr>

                    <td>

                        {{ $barang->nama_barang }}

                    </td>

                    <td>

                        <span class="kamar-badge">

                            🏠 {{ $barang->kamar->nomor_kamar }}

                        </span>

                    </td>

                    <td>

                        {{ $barang->jumlah }}

                    </td>

                    <td>

                        @if($barang->kondisi=='baik')

                            <span class="badge-kosong">

                                Baik

                            </span>

                        @else

                            <span class="badge-terisi">

                                Rusak

                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4"
                        style="text-align:center;padding:30px;color:#9ca3af;">

                        Belum ada barang kamar.

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>



    {{-- ========================= --}}
    {{-- LAYER 3 --}}
    {{-- ========================= --}}

    <div class="card">

        <div style="padding:22px;">

            <h3 style="font-size:16px;font-weight:700;color:#1e1b4b;margin-bottom:18px;">
                Barang Umum
            </h3>

            <table>

                <thead>

                <tr>

                    <th>Barang</th>

                    <th>Lokasi</th>

                    <th>Jumlah</th>

                    <th>Kondisi</th>

                </tr>

                </thead>

                <tbody>

                @forelse($barangUmum as $barang)

                <tr>

                    <td>

                        {{ $barang->nama_barang }}

                    </td>

                    <td>

                        {{ $barang->lokasi }}

                    </td>

                    <td>

                        {{ $barang->jumlah }}

                    </td>

                    <td>

                        @if($barang->kondisi=='baik')

                            <span class="badge-kosong">

                                Baik

                            </span>

                        @else

                            <span class="badge-terisi">

                                Rusak

                            </span>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4"
                        style="text-align:center;padding:30px;color:#9ca3af;">

                        Belum ada barang umum.

                    </td>

                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection