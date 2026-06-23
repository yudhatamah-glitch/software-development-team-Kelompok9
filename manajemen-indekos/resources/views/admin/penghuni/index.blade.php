@extends('layouts.admin')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="page-wrap fade-up">

    {{-- Header --}}
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:22px;flex-wrap:wrap;gap:12px;">
        <div>
            <h1 style="font-size:20px;font-weight:800;color:#1e1b4b;margin-bottom:3px;">Data Penghuni</h1>
            <p style="font-size:13px;color:#9ca3af;">Kelola data penghuni kos</p>
        </div>
        <a href="/admin/penghuni/create" class="btn-tambah">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Penghuni
        </a>
    </div>

    {{-- Search --}}
    @include('components.search-table',[
        'placeholder'=>'Cari nama penghuni...'
    ])

    {{-- Tabel --}}
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th class="center" style="width:52px;">No</th>
                    <th>Nama</th>
                    <th class="center">Kamar</th>
                    <th>No HP</th>
                    <th class="center"; justify-content:left;>Aksi</th>
                </tr>
            </thead>
            <tbody id="tabelBody">

            @forelse ($penghunis as $penghuni)
            <tr class="penghuni-row"
                data-nama="{{ strtolower($penghuni->nama) }}">

                <!-- NOMOR -->
                <td class="center" style="color:#9ca3af;font-size:12px;">
                    {{ $loop->iteration }}
                </td>

                <!-- NAMA PENGHUNI -->
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="avatar">
                            {{ strtoupper(substr($penghuni->nama,0,2)) }}
                        </div>

                        <span style="font-weight:600;color:#1e1b4b;">
                            {{ $penghuni->nama }}
                        </span>
                    </div>
                </td>

                <!-- NO KAMAR -->
                <td class="center">
                    <span class="kamar-badge">
                        🏠 {{ $penghuni->kamar->nomor_kamar ?? '-' }}
                    </span>
                </td>
                
                <!-- NO HP -->
                <td style="font-weight:600;color:#1e1b4b;">
                    {{ $penghuni->no_hp }}
                </td>

                <!-- AKSI -->
                <td class="center">
                    <div style="display:flex;gap:6px;justify-content:left;">

                        <a href="{{ route('admin.penghuni.edit', $penghuni->id) }}"
                        class="action-btn btn-edit">
                            Edit
                        </a>

                        <form action="{{ route('admin.penghuni.destroy', $penghuni->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="action-btn btn-hapus">
                                Hapus
                            </button>

                        </form>

                    </div>
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="5"
                    style="text-align:center;padding:30px;color:#9ca3af;">
                    Belum ada data penghuni.
                </td>
            </tr>

            @endforelse

            </tbody>
        </table>

        {{-- Empty search --}}
        @include('components.empty-search',[
            'title'=>'Penghuni tidak ditemukan',
            'subtitle'=>'Coba kata kunci lain'
        ])
    </div>

</div>

<script>
function filterTabel() {
    var keyword = document.getElementById('searchInput').value.toLowerCase();
    var rows    = document.querySelectorAll('.penghuni-row');
    var visible = 0;
    rows.forEach(function(row) {
        var nama = row.getAttribute('data-nama') || '';
        var show = nama.includes(keyword);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    document.getElementById('emptySearch').style.display = visible === 0 ? 'block' : 'none';
}
</script>

@endsection