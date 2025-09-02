<?php

use App\Http\Controllers\AdsController;
use App\Mail\AdsNew;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});


Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
