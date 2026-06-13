<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;

Route::resource("/buku", BukuController::class);
Route::resource("/anggota", AnggotaController::class)->parameters([
    "anggota" => "anggota",
]);
Route::resource("/transaksi", TransaksiController::class);

Route::get("/", function () {
  return view("welcome");
});
