<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\MainController::class, 'index'])->name('index');
Route::get('/introduce', [\App\Http\Controllers\MainController::class, 'introduce_page'])->name('introduce');
Route::get('/cart', [\App\Http\Controllers\MainController::class, 'cart_page'])->name('cart.page');
Route::get('/all', [\App\Http\Controllers\MainController::class, 'all_page'])->name('all.page');
Route::get('/popular', [\App\Http\Controllers\MainController::class, 'popular_page'])->name('popular.page');
Route::get('/notice', [\App\Http\Controllers\MainController::class, 'notice_page'])->name('notice.page');
Route::get('/all_manage', [\App\Http\Controllers\MainController::class, 'all_manage_page'])->name('all.manage.page');
Route::get('/member', [\App\Http\Controllers\MainController::class, 'member'])->name('member');

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::get('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::get('/cart/{id}',[\App\Http\Controllers\CartController::class, 'cart_data'])->name('cart');
Route::get('/up/{id}',[\App\Http\Controllers\CartController::class, 'up'])->name('up');
Route::get('/down/{id}',[\App\Http\Controllers\CartController::class, 'down'])->name('down');

Route::get('/goods/modify/{id}', [\App\Http\Controllers\GoodsController::class, 'modify_page'])->name('goodsModifyPage');
Route::post('/goods/modify/{id}', [\App\Http\Controllers\GoodsController::class, 'modify'])->name('goodsModify');
Route::post('/goods/create', [\App\Http\Controllers\GoodsController::class, 'create'])->name('goods.create');
Route::get('/delete/{id}', [\App\Http\Controllers\GoodsController::class, 'delete'])->name('delete');

Route::post('/notice/create', [\App\Http\Controllers\NoticeController::class, 'notice_create'])->name('notice.add');
Route::get('/notice/delete/{id}', [\App\Http\Controllers\NoticeController::class, 'notice_delete'])->name('notice.delete');

