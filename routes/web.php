<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\ArtController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ArtController;



Route::get('/', function () {
    return view('index');
});

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
Route::get("/ads/{id}/edit", [AdsController::class,"edit"])->name("ads.edit");
Route::put("/ads/{id}", [AdsController::class,"update"])->name("ads.update");
Route::delete("/ads/{id}", [AdsController::class,"delete"])->name("ads.delete");
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::get("/profil",[ProfilController::class,"show"])->name("show.profil");
Route::post('/register', [RegisterController::class, 'Register'])->name('regtration.register');
Route::get('/article',[ArtController::class,'showPrivate'])->name('Personal');
Route::delete("/ads/{id}", [AdsController::class,"delete"])->name("ads.delete");