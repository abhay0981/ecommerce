<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;



Route::get('/', [MasterController::class, 'landing'])->name('landing');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'view'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::middleware(['loginCheck'])->group(function () {
    Route::get('/dashboard', [Dashboard::class, 'index'])->name('dashboard');

    Route::prefix('master')->group(function () {
        Route::get('/vendor', [MasterController::class, 'vendor'])->name('master.vendor');
        Route::post('/vendor', [MasterController::class, 'addvendor'])->name('master.addvendor');
        Route::get('/vendor_list', [MasterController::class, 'vendorlist'])->name('master.vendorlist');
        Route::post('/vendor_list/{id}', [MasterController::class, 'updatevendor'])->name('master.updatevendor');
        Route::get('/editvendor', [MasterController::class, 'editvendor'])->name('master.editvendor');
        Route::get('/vendor_list/{id}', [MasterController::class, 'deletevendor'])->name('master.deletevendor');
        Route::post('/vendor_list/{id}', [MasterController::class, 'approve'])->name('master.approve');
    });
    Route::prefix('delivery')->group(function () {
        Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery.addpartner');
        Route::post('/delivery', [DeliveryController::class, 'addpartner'])->name('delivery.addpartner');
        Route::get('/partnerlist', [DeliveryController::class, 'partnerlist'])->name('delivery.partnerlist');
        Route::get('/updatepartner', [DeliveryController::class, 'updatepartner'])->name('delivery.updatepartner');
        Route::post('/partnerlist/{id}', [DeliveryController::class, 'update'])->name('delivery.update');
        Route::get('/partnerlist/{id}', [DeliveryController::class, 'delete'])->name('delivery.delete');
        Route::get('/orders', [DeliveryController::class, 'order'])->name('delivery.order');
        Route::post('/acceptorder/{id}', [DeliveryController::class, 'acceptorder'])->name('delivery.acceptorder');
    });
    Route::prefix('category')->group(function () {
        Route::get('/category', [CategoryController::class, 'index'])->name('category.add');
        Route::post('/category', [CategoryController::class, 'add'])->name('category.add');
        Route::get('/list', [CategoryController::class, 'list'])->name('category.list');
        Route::get('/update', [CategoryController::class, 'update'])->name('category.update');
        Route::post('/category/{id}', [CategoryController::class, 'updateproduct'])->name('category.updateproduct');
        Route::get('/category/{id}', [CategoryController::class, 'delete'])->name('category.delete');
    });
    Route::prefix('subcategory')->group(function(){
        Route::get('/subcategory', [CategoryController::class, 'addsubcategory'])->name('subcategory.addsubcategory');
        Route::post('/subcategory', [CategoryController::class, 'makesubcategory'])->name('subcategory.makesubcategory');
        Route::get('/updatesub', [CategoryController::class, 'updatesub'])->name('subcategory.updatesub');
        Route::post('/subcategory/{id}', [CategoryController::class, 'updatesubcat'])->name('subcategory.updatesubcat');
        Route::get('/subcategory/{id}', [CategoryController::class, 'deletesubcat'])->name('subcategory.deletesubcat');

    });
    Route::get('/user', [MasterController::class, 'user'])->name('user');
    Route::prefix('product')->group(function () {
        Route::get('/product', [ProductController::class, 'index'])->name('product.addproduct');
        Route::post('/product', [ProductController::class, 'create'])->name('product.create');
        Route::get('product/list', [ProductController::class, 'show'])->name('product.show');
        Route::get('product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
        Route::post('product/edit/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::get('product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
        Route::post('product/details/{id}', [ProductController::class, 'addtocart'])->name('product.addtocart');
        Route::get('/cart', [ProductController::class, 'cartlist'])->name('product.cartlist');
        Route::get('/cart/remove/{id}', [ProductController::class, 'removeCart'])->name('cart.removeCart');
        Route::post('/cart/checkout', [ProductController::class, 'checkout'])->name('cart.checkout');
        Route::post('/place-order', [ProductController::class, 'placeOrder'])->name('place.order');
    });
});
Route::get('/landing_page', [MasterController::class, 'landing'])->name('landing');
Route::get('product/details/{id}', [MasterController::class, 'details'])->name('product.details');
