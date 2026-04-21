<?php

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
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;


Route::post('/login',[UserController::class,'login']);

Route::middleware(['jwt-auth'])->group(function() {
Route::post('/product',[ProductController::class, 'store']);
Route::get('/product',[ProductController::class, 'showAll']);
Route::get('/product/{id}',[ProductController::class, 'showById']);
Route::get('/product/search/product_name={product_name}',[ProductController::class, 'showByName']);
Route::put('/product/{id}',[ProductController::class, 'update']);
Route::delete('/product/{id}',[ProductController::class, 'delete']);
});

