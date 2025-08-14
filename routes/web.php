<?php

use App\Http\Controllers\FriendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FriendController::class, 'index'])->name('asado.index');
Route::post('/friends', [FriendController::class, 'storeFriend'])->name('friends.store');
Route::post('/order-items', [FriendController::class, 'storeOrderItem'])->name('order-items.store');
Route::delete('/friends/{friend}', [FriendController::class, 'destroyFriend'])->name('friends.destroy');
Route::delete('/order-items/{orderItem}', [FriendController::class, 'destroyOrderItem'])->name('order-items.destroy');
