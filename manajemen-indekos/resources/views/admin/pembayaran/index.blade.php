@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="page-wrap fade-up">

    {{-- Header --}}
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;margin-bottom:24px;">
        <div>
            <h1 style="font-size:22px;font-weight:800;color:#1e1b4b;">Pembayaran</h1>
            <p style="font-size:13px;color:#9ca3af;margin-top:3px;">Monitoring pembayaran sewa penghuni kos</p>
        </div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <a href="/admin/pembayaran/tambah"
               style="display:inline-flex;align-items:center;gap:7px;padding:10px 18px;background:linear-gradient(135deg,#6366f1,#818cf8);color:white;border-radius:12px;font-size:13px;font-weight:600;text-decoration:none;box-shadow:0 4px 12px rgba(99,102,241,0.25);transition:opacity 0.2s;"
               onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Pembayaran
            </a>
            <div style="position:relative;">
                <svg fill="none" stroke="#9ca3af" viewBox="0 0 24 24" width="15" height="15"
                     style="position:absolute;left:11px;top:50%;transform:translateY(-50%);pointer-events:none;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                </svg>
                <input type="text" placeholder="Cari penghuni..."
                       class="search-input" id="searchInput" onkeyup="searchTable()">
            </div>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid md:grid-cols-3 gap-4 mb-6">

        <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#818cf8);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;position:relative;z-index:1;">
                <div style="width:34px;height:34px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <svg fill="none" stroke="white" viewBox="0 0 24 24" width="17" height="17"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 1v8m0 0v1"/></svg>
                </div>
                <p style="font-size:13px;opacity:0.85;">Total Pembayaran</p>
            </div>

            <!-- TOTAL PEMBAYARAN -->
            <h2 style="font-size:22px;font-weight:800;position:relative;z-index:1;">Rp {{ number_format($totalPembayaran,0,',','.') }}</h2>

            <p style="font-size:11px;opacity:0.65;margin-top:3px;position:relative;z-index:1;">Bulan ini</p>
        </div>

        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;position:relative;z-index:1;">
                <div style="width:34px;height:34px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <svg fill="none" stroke="white" viewBox="0 0 24 24" width="17" height="17"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p style="font-size:13px;opacity:0.85;">Sudah Lunas</p>
            </div>

            <!-- SUDAH LUNAS -->
            <h2 style="font-size:22px;font-weight:800;position:relative;z-index:1;">{{ $totalLunas }} Penghuni</h2>

            <p style="font-size:11px;opacity:0.65;margin-top:3px;position:relative;z-index:1;">Dari 10 penghuni</p>
        </div>

        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;position:relative;z-index:1;">
                <div style="width:34px;height:34px;background:rgba(255,255,255,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <svg fill="none" stroke="white" viewBox="0 0 24 24" width="17" height="17"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p style="font-size:13px;opacity:0.85;">Belum Bayar</p>
            </div>

            <!-- BELUM BAYAR -->
            <h2 style="font-size:22px;font-weight:800;position:relative;z-index:1;">{{ $totalBelumBayar }} Penghuni</h2>
            
            <p style="font-size:11px;opacity:0.65;margin-top:3px;position:relative;z-index:1;">Perlu ditagih</p>
        </div>

    </div>

    {{-- Filter Bulan --}}
    <div style="margin-bottom:16px;display:flex;gap:10px;flex-wrap:wrap;align-items:flex-start;">

        <button class="filter-btn active"
                onclick="filterPembayaran('', '')">
            Semua
        </button>

        <details>

            <summary class="filter-btn">
                {{ $currentYear }}
            </summary>

            <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">

                @for($bulan = 1; $bulan <= $currentMonth; $bulan++)

                    <button
                        type="button"
                        class="filter-btn"
                        onclick="filterPembayaran({{ $currentYear }}, {{ $bulan }})">

                        {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }}

                    </button>

                @endfor

            </div>

        </details>

    </div>

    {{-- Table --}}
    <div class="glass-card">
        <table class="w-full">
            <thead class="table-head">
                <tr>
                    <th>Nama Penghuni</th>
                    <th class="center">Kamar</th>
                    <th class="center">Bulan</th>
                    <th class="center">Jumlah</th>
                    <th class="center">Status</th>
                    <th class="center">Aksi</th>
                </tr>
            </thead>
            <tbody id="paymentTable">

                <tbody id="paymentTable">

                @forelse($pembayarans as $p)

                <tr
                    data-tahun="{{ $p->tahun }}"
                    data-bulan="{{ $p->bulan }}"
                >

                
                {{-- NAMA PENGHUNI --}}
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">

                        <div class="avatar"
                            style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">

                            {{ strtoupper(substr($p->penghuni->nama,0,2)) }}

                        </div>

                        <div>

                            <p style="font-weight:700;color:#1e1b4b;">
                                {{ $p->penghuni->nama }}
                            </p>

                            <p style="font-size:11px;color:#9ca3af;">
                                Penghuni aktif
                            </p>

                        </div>

                    </div>
                </td>


                {{-- KAMAR --}}
                <td class="center"
                    style="font-weight:600;">

                    {{ $p->penghuni->kamar->nomor_kamar ?? '-' }}

                </td>


                {{-- BULAN --}}
                <td class="center">

                    {{ \Carbon\Carbon::create()->month($p->bulan)->translatedFormat('F') }}
                    {{ $p->tahun }}

                </td>


                {{-- TAGIHAN --}}
                <td class="center"
                    style="font-weight:700;color:#4f46e5;">

                    Rp {{ number_format($p->tagihan,0,',','.') }}

                </td>


                {{-- STATUS --}}
                <td class="center">

                    @if($p->status == 'lunas')

                        <span class="status lunas">
                            ● Lunas
                        </span>

                    @elseif($p->status == 'cicil')

                        <span class="status menunggu">
                            ● Cicil
                        </span>

                    @else

                        <span class="status belum">
                            ● Belum Bayar
                        </span>

                    @endif

                </td>


                {{-- AKSI --}}
                <td class="center">

                    @if($p->status != 'lunas')

                        <button class="btn-reminder">

                            <svg fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                width="12"
                                height="12">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>

                            </svg>

                            Reminder

                        </button>

                    @else

                        <span class="btn-lunas">

                            <svg fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                width="12"
                                height="12">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                            </svg>

                            Lunas

                        </span>

                    @endif

                </td>
                

                </tr>

                @empty

                <tr>

                
                <td colspan="6"
                    style="text-align:center;padding:30px;color:#9ca3af;">

                    Belum ada data pembayaran.

                </td>
                

                </tr>

                @endforelse

                </tbody>


            </tbody>
        </table>

        <div id="emptyState" style="display:none;" class="empty-state">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="38" height="38" style="margin:0 auto 10px;opacity:0.3;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/></svg>
            <p style="font-size:14px;font-weight:600;">Data tidak ditemukan</p>
            <p style="font-size:12px;margin-top:3px;">Coba kata kunci atau filter lain</p>
        </div>

    </div>

</div>

<script>
function searchTable() {
    var input = document.getElementById('searchInput').value.toLowerCase();
    var rows  = document.querySelectorAll('#paymentTable tr');
    var vis   = 0;
    rows.forEach(function(row) {
        var match = row.innerText.toLowerCase().includes(input);
        row.style.display = match ? '' : 'none';
        if (match) vis++;
    });
    document.getElementById('emptyState').style.display = vis === 0 ? 'block' : 'none';
}

function filterBulan(btn, bulan) {
    document.querySelectorAll('.filter-btn').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    var rows = document.querySelectorAll('#paymentTable tr');
    var vis  = 0;
    rows.forEach(function(row) {
        var rb   = row.getAttribute('data-bulan') || '';
        var show = bulan === '' || rb === bulan;
        row.style.display = show ? '' : 'none';
        if (show) vis++;
    });
    document.getElementById('emptyState').style.display = vis === 0 ? 'block' : 'none';
}

function filterPembayaran(tahun, bulan)
{
    let rows = document.querySelectorAll('#paymentTable tr');
    let visible = 0;

    rows.forEach(function(row){

        let rtahun = row.dataset.tahun;
        let rbulan = row.dataset.bulan;

        let show =
            (tahun == '' || rtahun == tahun) &&
            (bulan == '' || rbulan == bulan);

        row.style.display = show ? '' : 'none';

        if(show) visible++;
    });

    document.getElementById('emptyState').style.display =
        visible === 0 ? 'block' : 'none';
}
</script>

@endsection