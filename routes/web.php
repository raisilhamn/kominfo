<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Web\JabatanController as WebJabatanController;
use App\Http\Controllers\Web\PegawaiController as WebPegawaiController;
use App\Http\Controllers\Web\PresensiController as WebPresensiController;
use App\Livewire\Dashboard;
use App\Livewire\Jabatan\Index as JabatanIndex;
use App\Livewire\Pegawai\Index as PegawaiIndex;
use App\Livewire\Presensi\Index as PresensiIndex;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', Dashboard::class)->name('dashboard');
    Route::get('/tokens', \App\Livewire\Api\Tokens::class)->name('tokens.index');
    Route::get('/docs-api', \App\Livewire\Api\Docs::class)->name('api.docs');

    Route::prefix('master')->group(function () {
        Route::get('/jabatan', JabatanIndex::class)->name('jabatan.index');
        Route::post('/jabatan', [WebJabatanController::class, 'store'])->name('jabatan.store');
        Route::get('/jabatan/{jabatan}/edit', function ($id) {
            return redirect()->route('jabatan.index', ['edit' => $id]);
        })->name('jabatan.edit');
        Route::put('/jabatan/{jabatan}', [WebJabatanController::class, 'update'])->name('jabatan.update');
        Route::delete('/jabatan/{jabatan}', [WebJabatanController::class, 'destroy'])->name('jabatan.destroy');

        Route::get('/pegawai', PegawaiIndex::class)->name('pegawai.index');
        Route::post('/pegawai', [WebPegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('/pegawai/{pegawai}/edit', function ($id) {
            return redirect()->route('pegawai.index', ['edit' => $id]);
        })->name('pegawai.edit');
        Route::put('/pegawai/{pegawai}', [WebPegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('/pegawai/{pegawai}', [WebPegawaiController::class, 'destroy'])->name('pegawai.destroy');

        Route::get('/presensi', PresensiIndex::class)->name('presensi.index');
        Route::post('/presensi', [WebPresensiController::class, 'store'])->name('presensi.store');
        Route::get('/presensi/{presensi}/edit', [PresensiIndex::class, 'edit'])->name('presensi.edit');
        Route::put('/presensi/{presensi}', [WebPresensiController::class, 'update'])->name('presensi.update');
        Route::delete('/presensi/{presensi}', [WebPresensiController::class, 'destroy'])->name('presensi.destroy');
    });
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/laporan/export', [\App\Http\Controllers\LaporanController::class, 'export'])->name('laporan.export');
    Route::get('/laporan/pdf/gaji', [\App\Http\Controllers\PdfExportController::class, 'gaji'])->name('pdf.gaji');
    Route::get('/laporan/pdf/jabatan', [\App\Http\Controllers\PdfExportController::class, 'jabatan'])->name('pdf.jabatan');
    Route::get('/laporan/pdf/pegawai', [\App\Http\Controllers\PdfExportController::class, 'pegawai'])->name('pdf.pegawai');
    Route::get('/laporan/pdf/presensi', [\App\Http\Controllers\PdfExportController::class, 'presensi'])->name('pdf.presensi');
    Route::get('/laporan/excel/gaji', [\App\Http\Controllers\ExcelController::class, 'gaji'])->name('excel.gaji');
    Route::get('/laporan/excel/jabatan', [\App\Http\Controllers\ExcelController::class, 'jabatan'])->name('excel.jabatan');
    Route::get('/laporan/excel/pegawai', [\App\Http\Controllers\ExcelController::class, 'pegawai'])->name('excel.pegawai');
    Route::get('/laporan/excel/presensi', [\App\Http\Controllers\ExcelController::class, 'presensi'])->name('excel.presensi');
});

require __DIR__.'/settings.php';
