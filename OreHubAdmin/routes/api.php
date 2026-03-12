<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/products', [AuthController::class, 'products']);
Route::get('/testimonials', [AuthController::class, 'testimonials']);
Route::get('/faq', [AuthController::class, 'faq']);
Route::get('/productsDetails/{pdi}', [AuthController::class, 'products_details']);
Route::get('/relatedProducts/{catid}', [AuthController::class, 'relatedProducts']);
Route::post('/send-mail', [AuthController::class, 'sendMail']);
Route::get('/tonValue', [AuthController::class, 'getTonValues']);

// Routes protected by JWT middleware
Route::middleware(['auth:api'])->group(function () {
    Route::get('/user', [AuthController::class, 'getUserDetails']);
    Route::get('/user/orders', [AuthController::class, 'getUserOrders']);
    Route::get('/cart', [AuthController::class, 'getCart']);
    Route::post('/cart/add', [AuthController::class, 'addToCart']);
    Route::delete('/cart/remove/{id}', [AuthController::class, 'removeFromCart']);
    Route::post('/checkout', [AuthController::class, 'checkout']);
    Route::get('/user/order/invoice/{orderid}', [AuthController::class, 'downloadInvoice']);

    // New routes from the instruction
    Route::post('/user/cart/update', [AuthController::class, 'updateCartQuantity']); // This route was not in the original content
    Route::post('/user/checkout', [AuthController::class, 'checkout']); // This route was not in the original content
    // Note: '/user/orders' and '/user/order/invoice/{orderid}' are already defined above,
    // so these lines from the snippet are redundant if they are meant to be the same routes.
    // Assuming they are meant to be distinct or the snippet implies moving them.
    // For now, I'll add them as they appear in the snippet, assuming they might be distinct or a re-definition.

    // Wishlist Routes
    Route::post('/user/wishlist/toggle', [AuthController::class, 'toggleWishlist']);
    Route::get('/user/wishlist', [AuthController::class, 'getWishlist']);
});
