<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;

// Redirect halaman utama ke daftar buku (akan dicek oleh middleware auth)
Route::get('/', function () {
    return redirect()->route('book.index');
});

// Route Grup untuk User yang sudah login (auth) & terverifikasi email
Route::middleware(['auth', 'verified'])->group(function () {
    // Route CRUD Buku
    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
    Route::post('/book', [BookController::class, 'store'])->name('book.store');
    // BUG Typo nama function di route: 'serach' seharusnya 'search'
    Route::get('/book/search', [BookController::class, 'serach'])->name('book.search');
    Route::get('/book/edit/{id}', [BookController::class, 'edit'])->name('book.edit');
    Route::post('/book/update/{id}', [BookController::class, 'update'])->name('book.update');
    Route::post('/book/delete/{id}', [BookController::class, 'destroy'])->name('book.destroy');

    // Route khusus level admin (CRUD User)
    // BUG Alias Middleware: alias di bootstrap/app.php adalah 'admin', bukan 'is_admin'
    Route::middleware(['is_admin'])->group(function () {
        Route::resource('user', UserController::class);
    });
});
