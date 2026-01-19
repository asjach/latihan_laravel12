<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;
use App\Http\Controllers\PegawaiController;

Route::get("/", function () {
    return view("auth.login");
});

Auth::routes();
Route::get("/home", [App\Http\Controllers\HomeController::class,"index",])->name("home");

// Route::get("/pegawai", function () {
//     return view("pegawai");
// });

Route::fallback(function () {
    return view("404");
});

Route::resource('pegawai', PegawaiController::class);




// Route::get("/test", function () {
//     //redirect ke halaman dalam 1 domain
//     return redirect()->to("/");
//     //mengarahkan ke web berbeda
//     //return redirect()->away("www.google.com");
// });

// ROUTE PARAMETER
// Route::get("/pegawai/detail/{id}", function (int $id) {
//     return view("pegawai", [$id]);
// });
// Route::get('/coba_query', function(){
//     $pegawai = Pegawai::all();
//     dd($pegawai->toArray());
// });