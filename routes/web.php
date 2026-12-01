<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AODanaController;
use App\Http\Controllers\AODanaManagementController;
use App\Http\Controllers\KepalaBisnisController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

// Halaman login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');


// Proses login
Route::post('/login', function () {

    $credentials = request()->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {

        request()->session()->regenerate();

        // Login sebagai AO Dana
        if (Auth::user()->role === 'ao_dana') {
            return redirect()->route('ao.dashboard');
        }

        // Login sebagai Kepala Bidang Bisnis
        if (Auth::user()->role === 'kepala_bisnis') {
            return redirect()->route('kepala.dashboard');
        }

        // Jika role tidak dikenali
        Auth::logout();

        return back()->with('error', 'Role pengguna tidak dikenali.');
    }

    return back()->with('error', 'Email atau password salah.');

})->name('login.proses');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');

})->name('logout');


/*
|--------------------------------------------------------------------------
| AO DANA
|--------------------------------------------------------------------------
*/

Route::prefix('ao')->group(function () {

    // Dashboard AO Dana
    Route::get('/dashboard', [AODanaController::class, 'dashboard'])
        ->name('ao.dashboard');

    // Halaman rekap tabungan
    Route::get('/rekap', [AODanaController::class, 'rekap'])
        ->name('ao.rekap');

    // Form tambah rekap
    Route::get('/rekap/tambah', [AODanaController::class, 'createRekap'])
        ->name('ao.rekap.create');
    
    // Cari nasabah berdasarkan nomor rekening
    Route::get('/cari-nasabah/{no_rek}', [AODanaController::class, 'cariNasabah'])
        ->name('ao.cari.nasabah');

    // Proses simpan rekap
    Route::post('/rekap', [AODanaController::class, 'storeRekap'])
        ->name('ao.rekap.store');

    Route::get('/target', [AoDanaController::class, 'target'])
        ->name('ao.target');
});


/*
|--------------------------------------------------------------------------
| KEPALA BIDANG BISNIS
|--------------------------------------------------------------------------
*/

Route::prefix('kepala')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [KepalaBisnisController::class, 'dashboard'])
        ->name('kepala.dashboard');


    // Data Nasabah
    Route::get('/nasabah', [KepalaBisnisController::class, 'nasabah'])
        ->name('kepala.nasabah');


    // Form Tambah Nasabah
    Route::get('/nasabah/tambah', [KepalaBisnisController::class, 'createNasabah'])
        ->name('kepala.nasabah.create');


    // Proses Simpan Nasabah
    Route::post('/nasabah', [KepalaBisnisController::class, 'storeNasabah'])
        ->name('kepala.nasabah.store');


    // Form Tambah Tabungan
    Route::get('/nasabah/{id}/tabungan/tambah',
        [KepalaBisnisController::class, 'createTabungan']
    )->name('kepala.nasabah.tabungan.create');


    // Proses Simpan Tabungan
    Route::post('/nasabah/{id}/tabungan',
        [KepalaBisnisController::class, 'storeTabungan']
    )->name('kepala.nasabah.tabungan.store');


    // Rekap Tabungan
    Route::get('/rekap', [KepalaBisnisController::class, 'rekap'])
        ->name('kepala.rekap');


    // Edit Rekap
    Route::get('/rekap/{id}/edit',
        [KepalaBisnisController::class, 'editRekap']
    )->name('kepala.rekap.edit');


    // Update Rekap
    Route::put('/rekap/{id}',
        [KepalaBisnisController::class, 'updateRekap']
    )->name('kepala.rekap.update');


    // Hapus Rekap
    Route::delete('/rekap/{id}',
        [KepalaBisnisController::class, 'destroyRekap']
    )->name('kepala.rekap.destroy');

    // Tambah Rekapan Tabungan
    Route::get('/kepala/rekap/tambah', 
        [KepalaBisnisController::class, 'createRekap']
    )->name('kepala.rekap.create');

    Route::post('/kepala/rekap', 
        [KepalaBisnisController::class, 'storeRekap']
    )->name('kepala.rekap.store');

    // Pemantauan AO Dana
    Route::get('/pemantauan',
        [KepalaBisnisController::class, 'monitoring']
    )->name('kepala.pemantauan');

    
Route::get('/cari-rekening', [
    \App\Http\Controllers\KepalaBisnisController::class,
    'cariRekening'
])->name('kepala.rekening.cari');

// Target AO Dana
Route::get('/target',
    [KepalaBisnisController::class, 'target']
)->name('kepala.target');

Route::post('/target',
    [KepalaBisnisController::class, 'storeTarget']
)->name('kepala.target.store');

Route::delete('/target/{id}',
    [KepalaBisnisController::class, 'destroyTarget']
)->name('kepala.target.destroy');

Route::get('/ao', [AODanaManagementController::class, 'index'])
    ->name('kepala.ao.index');

Route::get('/ao/tambah', [AODanaManagementController::class, 'create'])
    ->name('kepala.ao.create');

Route::post('/ao', [AODanaManagementController::class, 'store'])
    ->name('kepala.ao.store');

Route::get('/ao/{id}/edit', [AODanaManagementController::class, 'edit'])
    ->name('kepala.ao.edit');

Route::put('/ao/{id}', [AODanaManagementController::class, 'update'])
    ->name('kepala.ao.update');

Route::delete('/ao/{id}', [AODanaManagementController::class, 'destroy'])
    ->name('kepala.ao.destroy');

});