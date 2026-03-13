<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ExploreController;

/*
|--------------------------------------------------------------------------
| Root redirect
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('photos.index')
        : redirect()->route('explore.index');
});

/*
|--------------------------------------------------------------------------
| Public routes (tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/explore', [ExploreController::class, 'index'])->name('explore.index');

/*
|--------------------------------------------------------------------------
| Guest only
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Auth routes — SEMUA route /photos/* ada di sini
| Tidak ada lagi wildcard di luar group, sehingga /photos/create
| dijamin tidak pernah tertangkap oleh /photos/{photo}
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Photos — urutan dalam group ini sudah aman karena tidak ada wildcard luar
    Route::get('/photos',                        [PhotoController::class, 'index'])->name('photos.index');
    Route::get('/photos/create',                 [PhotoController::class, 'create'])->name('photos.create');
    Route::post('/photos',                       [PhotoController::class, 'store'])->name('photos.store');
    Route::get('/photos/{photo}',                [PhotoController::class, 'show'])->name('photos.show');
    Route::get('/photos/{photo}/edit',           [PhotoController::class, 'edit'])->name('photos.edit');
    Route::put('/photos/{photo}',                [PhotoController::class, 'update'])->name('photos.update');
    Route::delete('/photos/{photo}',             [PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::patch('/photos/{photo}/visibility',   [PhotoController::class, 'toggleVisibility'])->name('photos.visibility');
    Route::post('/photos/{photo}/like',          [LikeController::class, 'toggle'])->name('photos.like');

    // Albums
    Route::resource('albums', AlbumController::class);
});
