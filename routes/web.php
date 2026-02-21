<?php

use App\Http\Controllers\ProdukCon;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RegisterCon;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PembelianCon;

Route::get('/', [ProdukCon::class, 'home'])->name('homeproduk');
Route::post('/pembelian/storeinput', [
    PembelianCon::class,
    'storeinput'
])->name('storeInputpembelian')->middleware('auth');
Route::get('/register', [
    RegisterCon::class,
    'register'
])->name('register');
Route::post('/register/action', [
    RegisterCon::class,
    'actionregister'
])->name('actionregister');
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
