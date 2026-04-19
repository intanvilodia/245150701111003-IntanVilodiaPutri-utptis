<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{id}', [ItemController::class, 'show']);
Route::post('/items', [ItemController::class, 'store']);
Route::put('/items/{id}', [ItemController::class, 'update']);
Route::patch('/items/{id}', [ItemController::class, 'patch']);
Route::delete('/items/{id}', [ItemController::class, 'destroy']);
Route::get('/items', function () {
    return response()->json([
        [
            "id" => 1,
            "nama" => "Sepatu",
            "harga" => 100000
        ],
        [
            "id" => 2,
            "nama" => "Tas",
            "harga" => 150000
        ]
    ]);
});