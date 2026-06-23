<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Penghuni</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/penghuni.css') }}">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body>

{{-- ORB BACKGROUND --}}
<div class="orb" style="width:360px;height:360px;background:#93c5fd;top:-80px;left:-100px;"></div>
<div class="orb" style="width:300px;height:300px;background:#c4b5fd;top:80px;right:-80px;"></div>
<div class="orb" style="width:260px;height:260px;background:#6ee7b7;bottom:40px;left:40%;"></div>

{{-- NAVBAR --}}
<nav style="position:sticky;top:0;z-index:40;background:rgba(255,255,255,0.25);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,0.3);">
    <div style="max-width:720px;margin:0 auto;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;">

        <div style="font-weight:800;color:#1e1b4b;">
            Indekos App
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button style="font-size:12px;background:#fee2e2;color:#dc2626;padding:6px 10px;border-radius:10px;">
                Logout
            </button>
        </form>

    </div>
</nav>

{{-- CONTENT --}}
<div style="max-width:720px;margin:0 auto;padding:28px 20px;position:relative;z-index:1;">

    {{-- HEADER --}}
    <div class="fade-up" style="margin-bottom:18px;">

        <h1 style="font-size:22px;font-weight:800;color:#1e1b4b;">
            Halo {{ ucfirst($penghuni->nama ?? '-') }} 👋
        </h1>

        <p style="font-size:13px;color:#9ca3af;">
            Ini Dashboard sewa kamar kamu
        </p>

        <a href="{{ route('penghuni.lapor_barang') }}"
           style="display:inline-block;margin-top:10px;background:#4f46e5;color:white;padding:10px 14px;border-radius:14px;font-size:13px;">
            Lapor Barang Rusak
        </a>

    </div>

    {{-- CARD 1: INFO KOS --}}
    <div class="card fade-up d1">

        <div class="card-label">Informasi Kos</div>

        <div class="row">
            <span class="row-label">Kamar</span>
            <span class="row-value">
                {{ $penghuni->kamar?->nomor_kamar ?? '-' }}
            </span>
        </div>

        <div class="row">
            <span class="row-label">Harga</span>
            <span class="row-value" style="color:#4f46e5;">
                Rp {{ number_format($penghuni->kamar?->harga ?? 0,0,',','.') }} / bulan
            </span>
        </div>

        <div class="row">
            <span class="row-label">Status</span>

            @if($penghuni->status === 'aktif')
                <span class="badge badge-green">Aktif</span>
            @else
                <span class="badge badge-yellow">Tidak aktif</span>
            @endif

        </div>

    </div>

    {{-- CARD 2 : STATUS SEWA --}}
    <div class="card fade-up d2" style="margin-top:14px;">

        <div class="card-label">
            Status Sewa
        </div>

        @php
            $now = now();

            $pembayaranBulanIni = $pembayaranTerakhir
                && $pembayaranTerakhir->bulan == $now->month
                && $pembayaranTerakhir->tahun == $now->year;
        @endphp


        {{-- BULAN --}}
        <div class="row">

            <span class="row-label">
                Bulan
            </span>

            <span class="row-value">

                @if($pembayaranBulanIni)

                    {{ $pembayaranTerakhir->nama_bulan }}
                    {{ $pembayaranTerakhir->tahun }}

                @else

                    {{ now()->translatedFormat('F Y') }}

                @endif

            </span>

        </div>


        {{-- STATUS PEMBAYARAN --}}
        <div class="row">

            <span class="row-label">
                Status
            </span>

            @if(!$pembayaranBulanIni)

                <span class="badge badge-yellow">
                    Belum dibuat
                </span>

            @elseif($pembayaranTerakhir->status == 'lunas')

                <span class="badge badge-green">
                    ✓ Lunas
                </span>

            @elseif($pembayaranTerakhir->status == 'cicil')

                <span class="badge badge-yellow">
                    Cicilan
                </span>

            @else

                <span class="badge badge-yellow">
                    Belum Lunas
                </span>

            @endif

        </div>


        {{-- TOMBOL --}}
        <div style="margin-top:16px;">

            @if(!$pembayaranBulanIni)

                {{-- Belum ada data pembayaran bulan ini --}}
                <form
                    method="POST"
                    action="{{ route('penghuni.pembayaran.generate') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        style="
                            background:#4f46e5;
                            color:white;
                            padding:10px 16px;
                            border:none;
                            border-radius:12px;
                            font-size:13px;
                            font-weight:600;
                            cursor:pointer;
                        "
                    >

                        + Buat Pembayaran Bulan Ini

                    </button>

                </form>

            @elseif($pembayaranTerakhir->status != 'lunas')

                {{-- Sudah ada tagihan tetapi belum lunas --}}
                <a
                    href="{{ route('penghuni.pembayaran.bayar', $pembayaranTerakhir->id) }}"
                    style="
                        display:inline-block;
                        background:#10b981;
                        color:white;
                        padding:10px 16px;
                        border-radius:12px;
                        font-size:13px;
                        font-weight:600;
                    "
                >

                    Bayar

                </a>

            @endif

        </div>

    </div>

    {{-- CARD 3: LAPORAN AKTIF --}}
    <div class="card fade-up d3" style="margin-top:14px;">

        <div class="card-label">Laporan Barang Aktif</div>

        @forelse($laporanAktif as $lapor)
            <div class="row">

                <span class="row-label">
                    {{ $lapor->barang->nama_barang ?? '-' }}
                </span>

                <form method="POST" action="{{ route('penghuni.laporan.selesai', $lapor->id) }}">
                    @csrf
                    @method('PATCH')

                    <button class="badge badge-green">
                        Selesai
                    </button>
                </form>

            </div>
        @empty
            <div class="row-label">Tidak ada laporan aktif</div>
        @endforelse

    </div>

    {{-- CARD 4: RIWAYAT --}}
    <div class="card fade-up d3" style="margin-top:14px;">

        <div class="card-label">Riwayat Laporan</div>

        @forelse($laporanRiwayat as $lapor)
            <div class="row">

                <span class="row-label">
                    {{ $lapor->barang->nama_barang ?? '-' }}
                </span>

                <span class="badge badge-green">
                    Selesai
                </span>

            </div>
        @empty
            <div class="row-label">Belum ada riwayat</div>
        @endforelse

    </div>

</div>

</body>
</html>