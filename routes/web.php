<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdsController;
Route::get('/', function () {
    session()->flash("danger","cool");
    return view('index');})->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
Route::get("/ads/{id}/edit", [AdsController::class,"edit"])->name("ads.edit");
Route::post("/ads/{id}/edit", [AdsController::class,"update"])->name("ads.update");

