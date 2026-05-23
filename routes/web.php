<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProfilController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\DinasController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensi;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| PEGAWAI CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboard;
use App\Http\Controllers\Pegawai\DinasController as PegawaiDinas;
use App\Http\Controllers\Pegawai\AbsensiController as PegawaiAbsensi;
use App\Http\Controllers\Pegawai\NotifikasiController;

/*
|--------------------------------------------------------------------------
| AUTH (Login & Register)
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');


/*
|--------------------------------------------------------------------------
| ADMIN AREA (Guard: operator)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:operator')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/pegawai', PegawaiController::class);

        Route::get('/dinas', [DinasController::class, 'index'])
            ->name('dinas.index');

       Route::get('/dinas/{dinas_id}', [DinasController::class, 'show'])
    ->name('dinas.show');

Route::get('/dinas/{dinas_id}/edit', [DinasController::class, 'edit'])
    ->name('dinas.edit');

Route::put('/dinas/{dinas_id}', [DinasController::class, 'update'])
    ->name('dinas.update');

Route::post('/dinas/{dinas_id}/approve', [DinasController::class, 'approve'])
    ->name('dinas.approve');

Route::post('/dinas/{dinas_id}/reject', [DinasController::class, 'reject'])
    ->name('dinas.reject');

        Route::get('/absensi', [AdminAbsensi::class, 'index'])
            ->name('absensi.index');

        Route::get('/laporan/dinas', [LaporanController::class, 'index'])
            ->name('laporan.dinas');

        Route::get('/laporan/dinas/pdf', [LaporanController::class, 'pdf'])
            ->name('laporan.dinas.pdf');

        Route::resource('/users', UserController::class);

        
    // HALAMAN PROFIL
   Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::post('/profil/update', [ProfilController::class, 'update'])->name('profil.update');
    });


/*
|--------------------------------------------------------------------------
| PEGAWAI AREA (Guard: web)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:web')
    ->prefix('pegawai')
    ->name('pegawai.')
    ->group(function () {

        Route::get('/dashboard', [PegawaiDashboard::class, 'index'])
            ->name('dashboard');

        Route::get('/dinas', [PegawaiDinas::class, 'index'])
            ->name('dinas.index');

        Route::get('/dinas/create', [PegawaiDinas::class, 'create'])
            ->name('dinas.create');

        Route::post('/dinas', [PegawaiDinas::class, 'store'])
            ->name('dinas.store');

        Route::get('/absensi', [PegawaiAbsensi::class, 'index'])
            ->name('absensi.index');

        Route::post('/absensi', [PegawaiAbsensi::class, 'store'])
            ->name('absensi.store');

        Route::get('/notifikasi/baca/{id}', [NotifikasiController::class, 'baca'])
            ->name('notif.baca');

            Route::post(
'/dinas/{id}/upload-bukti',
[PegawaiDinas::class,'uploadBukti']
)->name('dinas.uploadBukti');
    });


   

