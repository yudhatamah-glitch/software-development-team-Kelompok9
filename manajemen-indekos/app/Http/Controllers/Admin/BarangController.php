<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kamar;
use App\Models\LaporanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // Barang milik kamar
        $barangKamar = Barang::with('kamar')
            ->whereNotNull('kamar_id')
            ->get()
            ->groupBy('kamar_id');

        $barangUmum = Barang::whereNull('kamar_id')
            ->get();

        // Riwayat laporan barang
        $laporanBarang = LaporanBarang::latest()->get();

        // Jumlah laporan aktif
        $laporanAktif = LaporanBarang::where('status', '!=', 'selesai')
            ->count();

        return view('admin.barang.index', compact(
            'barangKamar',
            'barangUmum',
            'laporanBarang',
            'laporanAktif'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN RIWAYAT LAPORAN
    |--------------------------------------------------------------------------
    */
    public function laporan()
    {
        $laporanBarang = LaporanBarang::latest()->get();

        return view('admin.barang.laporan', compact(
            'laporanBarang'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $kamars = Kamar::orderBy('nomor_kamar')->get();

        return view('admin.barang.create', compact(
            'kamars'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'foto_barang' => 'nullable|image|max:2048'
        ]);

        $foto = null;

        if ($request->hasFile('foto_barang')) {
            $foto = $request->file('foto_barang')
                ->store('barang', 'public');
        }

        Barang::create([
            'kamar_id'    => $request->kamar_id ?: null,
            'nama_barang' => $request->nama_barang,
            'lokasi'      => $request->lokasi,
            'foto_barang' => $foto,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);

        $kamars = Kamar::orderBy('nomor_kamar')->get();

        return view('admin.barang.edit', compact(
            'barang',
            'kamars'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required',
            'foto_barang' => 'nullable|image|max:2048'
        ]);

        $foto = $barang->foto_barang;

        if ($request->hasFile('foto_barang')) {

            // hapus foto lama
            if ($barang->foto_barang) {
                Storage::disk('public')
                    ->delete($barang->foto_barang);
            }

            $foto = $request->file('foto_barang')
                ->store('barang', 'public');
        }

        $barang->update([
            'kamar_id'    => $request->kamar_id ?: null,
            'nama_barang' => $request->nama_barang,
            'lokasi'      => $request->lokasi,
            'foto_barang' => $foto,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil diperbarui');
    }


    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->foto_barang) {
            Storage::disk('public')
                ->delete($barang->foto_barang);
        }

        $barang->delete();

        return back()
            ->with('success', 'Barang berhasil dihapus');
    }
}

