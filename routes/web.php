<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dataController;

Route::get('/', [dataController::class, 'index'])->name("halaman");
Route::delete('/delete/{id}', [dataController::class, 'destroy'])->name("delete");
Route::get('/data/tambah', [dataController::class, 'create'])->name('add');
Route::post('/data/simpan', [dataController::class, 'store'])->name('data.store');
Route::get('/edit/{id}/edit', [dataController::class, 'edit'])->name("edit");
Route::put('/data/{id}', [dataController::class, 'update'])->name("update");
