<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KondisiController;

Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

Route::resource('inventaris', InventarisController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('kondisi', KondisiController::class)->except(['show']);