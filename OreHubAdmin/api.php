<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/products', [AuthController::class, 'products']);
Route::get('/testimonials', [AuthController::class, 'testimonials']);
Route::get('/productsDetails/{pdi}', [AuthController::class, 'products_details']);
Route::get('/relatedProducts/{catid}', [AuthController::class, 'relatedProducts']);
