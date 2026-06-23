<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporBarangController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PenghuniController;
use App\Http\Controllers\Admin\KamarController;

use App\Http\Controllers\Penghuni\DashboardController as PenghuniDashboardController;
use App\Http\Controllers\Penghuni\PembayaranController as PenghuniPembayaranController; 

/*
|--------------------------------------------------------------------------
| HALAMAN PENGUNJUNG
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index']);

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {

    $credentials = $request->only('username', 'password');

    if (!Auth::attempt($credentials)) {
        return back()->withErrors([
            'username' => 'username atau password salah',
        ]);
    }

    $request->session()->regenerate();

    $user = Auth::user();

    // =========================
    // ROLE ROUTING
    // =========================
    if ($user->role === 'admin') {
        return redirect('/admin');
    }

    if ($user->role === 'penghuni') {
        return redirect('/penghuni/dashboard');
    }

    // kalau role tidak dikenali
    Auth::logout();
    abort(403, 'Role tidak valid');
});

/*
|--------------------------------------------------------------------------
| HALAMAN ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | Barang
    |--------------------------------------------------------------------------
    */


    Route::get('/', [DashboardController::class, 'index']);

    Route::prefix('barang')->name('barang.')->group(function () {

        Route::get('/', [BarangController::class, 'index'])->name('index');
        Route::get('/create', [BarangController::class, 'create'])->name('create');
        Route::post('/', [BarangController::class, 'store'])->name('store');
        Route::get('/laporan', [BarangController::class, 'laporan'])->name('laporan');

    });


    Route::patch('/barang/selesai/{id}', [BarangController::class, 'selesai']);

    /*
    |--------------------------------------------------------------------------
    | Kamar
    |--------------------------------------------------------------------------
    */

    Route::resource('kamar', KamarController::class)
        ->names('kamar');

    /*
    |--------------------------------------------------------------------------
    | Penghuni (CRUD)
    |--------------------------------------------------------------------------
    */

    Route::resource('penghuni', PenghuniController::class)
        ->names('penghuni');

    /*
    |--------------------------------------------------------------------------
    | Pembayaran
    |--------------------------------------------------------------------------
    */

    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::get('/pembayaran/tambah', [PembayaranController::class, 'create']);
    Route::post('/pembayaran/simpan', [PembayaranController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| HALAMAN PENGHUNI
|--------------------------------------------------------------------------
*/

Route::prefix('penghuni')->group(function () {

    Route::get('/dashboard',
        [PenghuniDashboardController::class, 'dashboard']
    )->name('penghuni.dashboard');

    // GENERATE TAGIHAN BULAN INI
    Route::post('/pembayaran/generate',
        [PenghuniPembayaranController::class, 'createBulanIni']
    )->name('penghuni.pembayaran.generate');

    // HALAMAN BAYAR (FORM)
    Route::get('/pembayaran/{id}/bayar',
        [PenghuniPembayaranController::class, 'formBayar']
    )->name('penghuni.pembayaran.bayar');

    // PROSES BAYAR
    Route::post('/pembayaran/{id}/bayar',
        [PenghuniPembayaranController::class, 'storeBayar']
    )->name('penghuni.pembayaran.bayar.store');

    Route::get('/lapor-barang', [LaporBarangController::class, 'create'])
    ->name('penghuni.lapor_barang');

    Route::post('/lapor-barang', [LaporBarangController::class, 'store'])
        ->name('penghuni.lapor_barang.store');

});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');

})->name('logout');