<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\HaloController;
use App\Models\Buku;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "halo gw dari root";
});

Route::get("/belajar", function () {
    return "gw lagi belajar laravel";
});

Route::get("/belajar/{nama}", function ($nama) {
    return "halo nama gw $nama, gw lagi belajar laravel";
});

Route::get("/perkenalan/{nama}/{umur}/{jenis_kelamin}", function ($nama, $umur, $jenis_kelamin) {
    return "halo nama gw $nama, umur gw $umur, jenis kelamin gw $jenis_kelamin";
});

// // memangil view blade secara langsung
// Route::get("template", function () {
//     return view("halo.template");
// });

Route::get("/halo", [HaloController::class, "index"])->name('halo.index');



// main
Route::get("/buku", [BukuController::class, "index"])->name('buku.index');

Route::post("/buku", [BukuController::class, "store"])->name('buku.store');

Route::get("/buku/{id}/edit", [BukuController::class, 'edit'])->name('buku.edit');

Route::put("/buku/{id}/update", [BukuController::class, "update"])->name('buku.update');

Route::delete("/buku/{id}/delete", [BukuController::class, 'destroy'])->name('buku.delete');