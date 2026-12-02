<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\PilihDepartemen;
use App\Livewire\PenilaianKaryawan;

use App\Http\Controllers\RekapExportController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Penilaian Karyawan RSUD Otista
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('pilih-departemen');
})->name('root');

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/departemen', PilihDepartemen::class)
    ->name('pilih-departemen');

// ✅ pakai ID biar tidak pecah kalau slug berisi "/" atau URL
Route::get('/penilaian/{departemenId}', PenilaianKaryawan::class)
    ->whereNumber('departemenId')
    ->name('penilaian-karyawan');

Route::get('/terima-kasih', function () {
    return view('livewire.terima-kasih');
})->name('terima-kasih');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (LOGIN WAJIB)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return redirect('/admin');
    })->name('dashboard');

    Route::get('/admin/rekap-penilaian/export-excel', [RekapExportController::class, 'excel'])
        ->name('rekap.export.excel');

    Route::get('/admin/rekap-penilaian/export-pdf', [RekapExportController::class, 'pdf'])
        ->name('rekap.export.pdf');
});

require __DIR__ . '/auth.php';