@extends('layouts.penghuni')

@section('content')

<div style="max-width:720px;margin:0 auto;padding:24px 20px;">

    {{-- HEADER --}}
    <div style="margin-bottom:20px;">
        <h1 style="font-size:22px;font-weight:800;color:#1e1b4b;">
            Pembayaran Kamar
        </h1>
        <p style="font-size:13px;color:#6b7280;">
            Bulan {{ $pembayaran->bulan }} / {{ $pembayaran->tahun }}
        </p>
    </div>

    {{-- CARD INFO --}}
    <div style="background:white;border-radius:18px;padding:18px 20px;box-shadow:0 10px 30px rgba(0,0,0,0.06);margin-bottom:16px;">

        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;">
            <span style="color:#6b7280;font-size:13px;">Nama</span>
            <span style="font-weight:600;">{{ ucfirst($penghuni->nama) }}</span>
        </div>

        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;">
            <span style="color:#6b7280;font-size:13px;">Kamar</span>
            <span style="font-weight:600;">
                {{ $penghuni->kamar?->nomor_kamar ?? '-' }}
            </span>
        </div>

        <div style="display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #eee;">
            <span style="color:#6b7280;font-size:13px;">Tagihan</span>
            <span style="font-weight:700;color:#4f46e5;">
                Rp {{ number_format($pembayaran->tagihan,0,',','.') }}
            </span>
        </div>

        <div style="display:flex;justify-content:space-between;padding:10px 0;">
            <span style="color:#6b7280;font-size:13px;">Status</span>

            @if($pembayaran->status == 'lunas')
                <span style="color:#059669;font-weight:700;">Lunas</span>
            @elseif($pembayaran->status == 'cicil')
                <span style="color:#d97706;font-weight:700;">Cicilan</span>
            @else
                <span style="color:#dc2626;font-weight:700;">Belum Bayar</span>
            @endif

        </div>

    </div>

    {{-- FORM PEMBAYARAN --}}
    <div style="background:white;border-radius:18px;padding:18px 20px;box-shadow:0 10px 30px rgba(0,0,0,0.06);">

        <form method="POST" action="{{ route('penghuni.pembayaran.bayar.store', $pembayaran->id) }}">

            @csrf

            {{-- INPUT NOMINAL --}}
            <div style="margin-bottom:14px;">
                <label style="font-size:13px;color:#6b7280;">Bayar Sekarang</label>
                <input type="number"
                       name="dibayar"
                       min="0"
                       max="{{ $pembayaran->tagihan }}"
                       required
                       style="width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:10px;margin-top:6px;">
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                style="
                    width:100%;
                    background:#4f46e5;
                    color:white;
                    padding:12px;
                    border:none;
                    border-radius:12px;
                    font-weight:700;
                    cursor:pointer;
                ">
                Konfirmasi Pembayaran
            </button>

        </form>

    </div>

</div>

@endsection