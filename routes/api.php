<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::post('/login', [ApiController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/products', [ApiController::class, 'index']);
    Route::post('/cart/add', [ApiController::class, 'addToCart']);
    Route::delete('/cart/remove/{id}', [ApiController::class, 'removeFromCart']);
    Route::get('/cart', [ApiController::class, 'viewCart']);
    Route::post('/place-order', [ApiController::class, 'placeOrder']);
});
