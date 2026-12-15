<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/dessert');
        Route::get('dessert/export-pdf', [DessertController::class, 'exportPdf'])->name('dessert.pdf');
        Route::resource('dessert', DessertController::class);
    });
});
Route::get('/storage/desserts/{file}', function ($file) {
    $file = basename($file);
    foreach ([storage_path("app/public/desserts/{$file}"), database_path("seeders/images/{$file}")] as $path) {
        if (is_file($path)) {
            return response()->file($path);
        }
    }
    abort(404);
});