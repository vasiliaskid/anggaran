<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LampiranXiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Legacy redirect
    Route::redirect('/lampiran-xi', '/penjabaran-ix');

    // Modul Penjabaran IX (beserta Template Lampiran di dalam modulnya)
    Route::prefix('penjabaran-ix')->name('lampiran-xi.')->group(function () {
        Route::get('/', [LampiranXiController::class, 'index'])->name('index');
        Route::post('/upload', [LampiranXiController::class, 'upload'])->name('upload');
        Route::delete('/entry/{key}', [LampiranXiController::class, 'removeEntry'])->name('remove');
        Route::post('/clear', [LampiranXiController::class, 'clear'])->name('clear');
        Route::get('/download/excel', [LampiranXiController::class, 'downloadExcel'])->name('download.excel');
        Route::get('/download/pdf', [LampiranXiController::class, 'downloadPdf'])->name('download.pdf');

        Route::get('/template', [LampiranXiController::class, 'template'])->name('template');
        Route::post('/template', [LampiranXiController::class, 'uploadTemplate'])->name('template.upload');
        Route::get('/template/download', [LampiranXiController::class, 'downloadTemplate'])->name('template.download');
    });

    // Pengaturan (Admin)
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
