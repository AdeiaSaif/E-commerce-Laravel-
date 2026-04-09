<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Add_prodController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\searchController;
use App\Http\Controllers\shopController;
use App\Http\Controllers\AddToCart;
use App\Http\Controllers\signupController;
use App\Http\Controllers\logoinController;
Route::get('/',[Add_prodController::class,"home"]);
Route::view('add','add_product');
Route::view('/about','about')->name('about');
Route::post('added',[Add_prodController::class,"added"]);
Route::post('add_db',[Add_prodController::class,"add_db"]);
Route::post('sendMail',[EmailController::class,"sendmail"]);
Route::get('display/{id}',[Add_prodController::class,"display"]);
Route::post('search',[searchController::class,"search"]);
Route::post('search_by_filter',[searchController::class,"search_by_filter"]);
Route::get('/shop',[shopController::class,"shop"]);
Route::post('add_to_cart',[AddToCart::class,"add_to_cart"])->name('add_to_cart');
Route::get('show_cart',[AddToCart::class,"show_cart"]);
Route::post('/remove',[AddToCart::class,"remove"]);
Route::view('signup_page','signup');
Route::post('/sign_up',[signupController::class,"sign_up"]);
Route::view('login_page','login');
Route::post('/login',[logoinController::class,"login"]);

