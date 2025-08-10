<?php

use App\Http\Controllers\HomeController;
use App\Livewire\Home\Users\ChangePassword;
use App\Livewire\Home\Users\ForgetPassword;
use App\Livewire\Home\Users\ForgetVerifyPassword;
use App\Livewire\Home\Users\Login;
use App\Livewire\Home\Users\MobileVerify;
use App\Livewire\Home\Users\Register;
use Illuminate\Support\Facades\Route;

// ******************************? Home ******************************
Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home');

// ******************************? Search ******************************
Route::get('/search', 'App\Http\Controllers\HomeController@search')->name('search');

// ******************************? Auth ******************************
Route::get('login', Login::class)->name('login');
Route::get('register', Register::class)->name('register');
Route::post('logout', [HomeController::class, 'logout'])->name('logout');
Route::get('verify-mobile/{id}', MobileVerify::class)->name('mobile.verify');
Route::get('forget-password', ForgetPassword::class)->name('forget.password');
Route::get('verify-mobile-forget/{id}', ForgetVerifyPassword::class)->name('forget-verify-password');
Route::get('change-password/{id}', ChangePassword::class)->name('change.password');

// ******************************? Profile For Users ******************************
Route::get('/profile/addresses/{id}', [App\Http\Controllers\Home\ProfileController::class, 'getCities']);
Route::post('/profile/addresses/store', [App\Http\Controllers\Home\ProfileController::class, 'store'])->name('user.address.store');

Route::group(['prefix' => '/profile', 'middleware' => 'auth'], function (){
    Route::get('/', App\Livewire\Home\Profile\Index::class)->name('user.profile');
    Route::get('/addresses', App\Livewire\Home\Profile\Address::class)->name('user.address');
});

// ******************************? Product ******************************
Route::get('product/{slug}', 'App\Http\Controllers\Home\Products\ProductController@single')->name('product.single');
Route::get('product/category/{slug}', 'App\Http\Controllers\Home\Products\ProductController@category')->name('product.category');

// ******************************? Cart ******************************
Route::post('add-to-cart', 'App\Http\Controllers\Home\Products\CartController@add_to_cart')->name('add_to_cart');
Route::post('remove-cart', 'App\Http\Controllers\Home\Products\CartController@remove_cart')->name('remove_cart');
Route::get('cart', 'App\Http\Controllers\Home\Products\CartController@cart')->name('cart');

Route::post('add-to-cart-price', 'App\Http\Controllers\Home\Products\CartController@add_to_cart_price')->name('add_to_cart_price');

// ******************************? Payments ******************************
Route::get('product/{id}/purchase', 'App\Http\Controllers\Home\PurchaseController@purchase')->name('product.purchase');
Route::get('product/{id}/purchase/result', 'App\Http\Controllers\Home\PurchaseController@result')->name('product.result');

// ******************************? Vendor ******************************
Route::post('profile/vendor/request/{user}', 'App\Http\Controllers\Home\ProfileController@vendorRequest')->name('vendor.request');
Route::get('profile/vendor/product', 'App\Http\Controllers\Home\ProfileController@product')->name('vendor.product.get');
Route::post('profile/vendor/product/store', 'App\Http\Controllers\Home\ProfileController@productStore')->name('vendor.product.store');

Route::post('profile/payment/request', 'App\Http\Controllers\Home\ProfileController@paymentRequest')->name('vendor.payment.request');

Route::get('profile/payment/list', 'App\Http\Controllers\Home\ProfileController@paymentList')->name('vendor.payment.list');
