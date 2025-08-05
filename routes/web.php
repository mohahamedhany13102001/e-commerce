<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;


Route::get('/',[HomeController::class, 'home']);
Route::get('/dashboard',[HomeController::class, 'login_home'])->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/my_orders',[HomeController::class, 'my_orders'])->middleware(['auth', 'verified']);



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('admin/dashboard',[HomeController::class, 'index'])->middleware(['auth','admin']);
Route::get('view_category',[Admincontroller::class, 'view_category'])->middleware(['auth','admin']);
Route::post('add_category',[Admincontroller::class, 'add_category'])->middleware(['auth','admin']);
Route::get('delete_category/{id}',[Admincontroller::class, 'delete_category'])->middleware(['auth','admin']);
Route::get('edit_category/{id}',[Admincontroller::class, 'edit_category'])->middleware(['auth','admin']);
Route::post('update_category/{id}',[Admincontroller::class, 'update_category'])->middleware(['auth','admin']);
Route::get('add_product',[Admincontroller::class, 'add_product'])->middleware(['auth','admin']);
Route::post('upload_product',[Admincontroller::class, 'upload_product'])->middleware(['auth','admin']);
Route::get('view_product',[Admincontroller::class, 'view_product'])->middleware(['auth','admin']);
Route::get('delete_product/{id}',[Admincontroller::class, 'delete_product'])->middleware(['auth','admin']);
Route::get('edit_product/{id}',[Admincontroller::class, 'edit_product'])->middleware(['auth','admin']);
Route::post('update_product/{id}',[Admincontroller::class, 'update_product'])->middleware(['auth','admin']);
Route::get('product_search',[Admincontroller::class, 'product_search'])->middleware(['auth','admin']);


Route::get('product_details/{id}',[HomeController::class,'product_details']);
Route::get('add_carts/{id}',[HomeController::class,'add_carts'])->middleware(['auth', 'verified']);
Route::get('show_cart',[HomeController::class,'show_cart'])->middleware(['auth', 'verified']);
Route::get('delete_cart/{id}',[HomeController::class,'delete_cart'])->middleware(['auth', 'verified']);
Route::post('confirm_order',[HomeController::class,'confirm_order'])->middleware(['auth', 'verified']);
Route::get('view_orders',[AdminController::class,'view_orders'])->middleware(['auth', 'admin']);
Route::get('on_the_way/{id}', [AdminController::class, 'on_the_way'])->middleware(['auth', 'admin'])->name('orders.on_the_way');
Route::get('delivered/{id}', [AdminController::class, 'delivered'])->middleware(['auth', 'admin'])->name('orders.delivered');
Route::get('print_pdf/{id}', [AdminController::class, 'print_pdf'])->middleware(['auth', 'admin']);

