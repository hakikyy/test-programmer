<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProdukController;
use App\Http\Controllers\API\KategoriController;
use App\Http\Controllers\API\StatusController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Routes dengan prefix 'v1' dan name prefix 'api'
Route::prefix('v1')->name('api.')->group(function () {
    Route::apiResource('produk', ProdukController::class);
    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('status', StatusController::class);
});
