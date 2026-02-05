<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukWebController;

Route::get('/', function () {
    return view('welcome-new');
});

// Web Routes untuk PRODUK
Route::resource('produk', ProdukWebController::class);
