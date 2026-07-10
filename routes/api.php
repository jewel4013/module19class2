<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/apicheck', function(){
    return response()->json([
        'massage' => 'Api check success',
        'status' => '200'
    ]);
});
Route::get('/product', [ProductController::class, 'index']);
Route::get('product/{product}', [ProductController::class, 'show']);
Route::post('/product', [ProductController::class, 'store']);
