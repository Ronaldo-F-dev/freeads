<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
Route::get('/', function () {
    session()->flash("danger","cool");
    return view('index');})->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/passwordForgot', [ForgotPasswordController::class, 'forgotPasswordForm'])->name('password.forgot');
Route::post('/passwordForgot', [ForgotPasswordController::class, 'forgotPasswordFormPost'])->name('password.forgot.post');
Route::get('/passwordForgot/{token}', [ForgotPasswordController::class, 'Showlinkform'])->name('password.forgot.link');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/ads/new', [AdsController::class,"new"])->name("ads.new");
Route::post('/ads/new', [AdsController::class,"doNew"]);
Route::get("/ads/{id}/edit", [AdsController::class,"edit"])->name("ads.edit");
Route::post("/ads/{id}/edit", [AdsController::class,"update"])->name("ads.update");

