<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DataBankController as D;

Route::middleware(['auth', 'password.changed', 'role:admin,rw'])->group(function () {
    Route::get('/nasabah', [D::class, 'nasabah'])->name('nasabah');
    Route::post('/nasabah', [D::class, 'storeNasabah']);
    Route::post('/nasabah/{id}', [D::class, 'updateNasabah'])->whereNumber('id');
    Route::post('/nasabah/{id}/hapus', [D::class, 'deleteNasabah'])->whereNumber('id');

    Route::get('/unit', [D::class, 'unit'])->name('unit');
    Route::middleware('role:admin')->group(function () {
        Route::post('/unit', [D::class, 'storeUnit']);
        Route::post('/unit/{id}', [D::class, 'updateUnit'])->whereNumber('id');
        Route::post('/unit/{id}/hapus', [D::class, 'deleteUnit'])->whereNumber('id');
    });
});
