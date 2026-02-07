<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/menu/{table}', [MenuController::class, 'index']);
Route::post('/add-to-cart/{id}', [MenuController::class, 'addToCart']);
Route::get('/cart', [MenuController::class, 'cart']);
// Route::post('/place-order', [OrderController::class, 'placeOrder']);
Route::get('/', function () {
    return view('welcome');
});
Route::get('/order-status/{id}', [MenuController::class, 'orderStatus'])->name('order.status');
Route::post('/place-order', [MenuController::class, 'placeOrder']);
Route::get('/order-status-check/{id}', [MenuController::class, 'orderStatusCheck']);
Route::post('/cart/update/{id}', [MenuController::class, 'updateCart']);
Route::get('/cart-summary', function () {
    $cart = session('cart', []);
    $totalQty = 0;
    $totalAmount = 0;

    foreach ($cart as $id => $qty) {
        $item = \App\Models\MenuItem::find($id);
        $totalQty += $qty;
        $totalAmount += $item->price * $qty;
    }

    return response()->json([
        'totalQty' => $totalQty,
        'totalAmount' => $totalAmount
    ]);
});
Route::get('/my-orders', [MenuController::class, 'tableOrders']);

