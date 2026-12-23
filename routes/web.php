
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route barang yang bisa diakses semua pengguna
Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');

// Route yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Barang milik pengguna
    Route::get('/my-items', [ItemController::class, 'mine'])
        ->name('items.mine');

    // Tambah barang
    Route::get('/items/create', [ItemController::class, 'create'])
        ->name('items.create');

    Route::post('/items', [ItemController::class, 'store'])
        ->name('items.store');

    // Edit barang
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
        ->name('items.edit');

    Route::put('/items/{item}', [ItemController::class, 'update'])
        ->name('items.update');

    // Hapus barang
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])
        ->name('items.destroy');

    // Kategori
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->name('categories.destroy');

});

// Detail barang diletakkan setelah route create
Route::get('/items/{item}', [ItemController::class, 'show'])
    ->name('items.show');

// Authentication
Auth::routes();

Route::get('/home', [
    App\Http\Controllers\HomeController::class,
    'index'
])->name('home');
