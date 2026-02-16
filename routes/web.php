<?php

use App\Models\Inventaris;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\InventarisController;

// login
Route::get('/', [UserController::class, 'loginIndex'])->name('login');
Route::post('/', [UserController::class, 'authenticate']);
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// registrasi
Route::get('/register', [UserController::class, 'registerIndex']);
Route::post('/register', [UserController::class, 'store']);


Route::get('/inventaris/print', [InventarisController::class, 'printPdf'])
    ->name('inventaris.print')->middleware('auth');
    
Route::resource('inventaris', InventarisController::class)->names([
    'index' => 'inventaris.index',
    'create' => 'inventaris.create',
    'store' => 'inventaris.store',
    'show' => 'inventaris.show',
    'edit' => 'inventaris.edit',
    'update' => 'inventaris.update',
    'destroy' => 'inventaris.destroy'
])->middleware('auth');
// Route::get('/inventaris/create', [InventarisController::class, 'create'])->name('inventaris.create');
// Route::post('/inventaris/store', [InventarisController::class, 'store'])->name('inventaris.store');

Route::get('/inventaris/ruangan/create', [RuanganController::class, 'create'])->name('ruangan.create')->middleware('auth');
Route::post('/inventaris/ruangan/store', [RuanganController::class, 'store'])->name('ruangan.store')->middleware('auth');
Route::delete('/inventaris/ruangan/{id}', [RuanganController::class, 'destroy'])->name('ruangan.destroy')->middleware('auth');



