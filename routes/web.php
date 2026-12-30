<?php

use App\Http\Controllers\AdminAnalitiksController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminTugasController;
use App\Http\Controllers\AdminUsersController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\Web\HomeController;
use Illuminate\Support\Facades\Route;

// Public / Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index'])->name('index');
    Route::post('/submitLogin', [LoginController::class, 'submitLogin'])
        ->middleware('throttle:10,1')
        ->name('submitLogin');

    Route::get('/register/view', [RegisterController::class, 'index'])->name('registerForms');
    Route::post('/register/data', [RegisterController::class, 'submitRegister'])
        ->middleware('throttle:10,1')
        ->name('submitRegister');
});

// Logout (POST with CSRF protection for all authenticated users)
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated User Routes (Mahasiswa & Authenticated Users)
Route::middleware('users')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::post('/search', [SearchController::class, 'filterCatatan'])->name('filterCatatan');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');

    // CRUD Catatan / Jadwal Harian
    Route::post('/storeCatatan', [CatatanController::class, 'store'])->name('storeCatatan');
    Route::put('/updateCatatan/{id}', [CatatanController::class, 'update'])->name('updateCatatan');
    Route::put('/catatan/{id}/update-kategori', [CatatanController::class, 'updateKategori'])->name('updateKategori');
    Route::delete('/deleteCatatan/{id}', [CatatanController::class, 'destroy'])->name('deleteCatatan');

    // CRUD Tugas
    Route::post('/storeTugas', [TugasController::class, 'store'])->name('storeTugas');
    Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('updateTugas');
    Route::delete('/deleteTugas/{id}', [TugasController::class, 'delete'])->name('deleteTugas');
});

// Authenticated Admin Routes (Strictly Role === 1)
Route::middleware('admin')->group(function () {
    Route::get('/admin', [AdminAnalitiksController::class, 'index'])->name('adminPage');
    Route::get('/manageusers', [AdminUsersController::class, 'index'])->name('usersadmin');
    Route::get('/managekategori', [AdminKategoriController::class, 'index'])->name('kategoriadmin');
    Route::get('/managetugas', [AdminTugasController::class, 'index'])->name('tugasadmin');

    // Admin CRUD Users
    Route::post('/tambah-user', [AdminUsersController::class, 'storeUser'])->name('tambahUser');
    Route::put('/edit-user/{id}', [AdminUsersController::class, 'editUser'])->name('editUser');
    Route::delete('/delete-user/{id}', [AdminUsersController::class, 'deleteUser'])->name('deleteUser');

    // Admin CRUD Kategori
    Route::post('/tambah-kategori', [AdminKategoriController::class, 'storeKategori'])->name('tambahKategori');
    Route::put('/edit-kategori/{id}', [AdminKategoriController::class, 'editKategori'])->name('editKategori');
    Route::delete('/delete-kategori/{id}', [AdminKategoriController::class, 'deleteKategori'])->name('deleteKategori');
});
