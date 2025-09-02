<?php

use App\Http\Controllers\AdsController;
use App\Mail\AdsNew;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/login', function () {
    return view('login');
});


Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
Route::get("/ads/{id}/edit", [AdsController::class,"edit"])->name("ads.edit");
Route::post("/ads/{id}/edit", [AdsController::class,"update"])->name("ads.update");
