<?php

use App\Http\Controllers\AdsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    session()->flash('success', 'Ads ajouté avec succès');
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});


Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
