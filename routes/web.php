<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\ArtController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DetailAnnonceController;
Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
Route::get("/ads/{id}/edit", [AdsController::class,"edit"])->name("ads.edit");
Route::put("/ads/{id}", [AdsController::class,"update"])->name("ads.update");
Route::delete("/ads/{id}", [AdsController::class,"delete"])->name("ads.delete");
Route::get("/profil",[ProfilController::class,"show"])->name("show.profil");
Route::put("/profil",[ProfilController::class,"update"])->name("update.profil");
Route::put("/profil/update/password",[ProfilController::class,"changePassword"])->name("update.password");
Route::delete('/profil/{id}', [ProfilController::class, 'destroy'])->name('profil.destroy');
Route::get('/ads/search', [SearchController::class, 'search'])->name('ads.search');
Route::get("/forgot-password", function () {
    return view("send");
})->name("password.request");
Route::post("/forgot-password", [PasswordController::class, "sendLink"])->name("password.email");
Route::get("/forgot-password/sent", function () {
    return view("password-reset-sent");
})->name("password.reset.sent");
Route::get("/reset-password/{token}", [PasswordController::class, "reset"])->name("password.reset");
Route::post("/reset-password", [PasswordController::class, "update"])->name("password.update");
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'Register'])->name('regtration.register');
Route::get('/ads/{id}/detail', [DetailAnnonceController::class, 'show'])->name("annonce.detail");
Route::get('/annonces',[ArtController::class,'myAnnonce'])->name('mes_annonces');
Route::get('/contact', function(){
    return view('contact');
})->name('contact');
