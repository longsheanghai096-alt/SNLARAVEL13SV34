<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Route::get('/h', function () {
//     return view('home');
// });
// Route::get('/product', function () {
//     return view('product');
// });
// Route::get('/category/add', function () {
//     return view('category.add_category');
// });
// Route::get('/category/list', function () {
//     return view('category.list_category');
// });

// // Route from CustomerController
// Route::get(
//     '/customer/contact',
//     [CustomerController::class, 'contact']
// );
// Route::get(
//     '/customer/about',
//     [CustomerController::class, 'about']
// );

// Route::get(
//     '/customer/add_customer',
//     [CustomerController::class, 'store']
// );
// Route::get(
//     '/customer/list_customer',
//     [CustomerController::class, 'show']
// );

// // Route from ProductController
// Route::get(
//     '/product/edit_product',
//     [ProductController::class, 'edit']
// );

// // Route from StudentController
// Route::get(
//     '/s',
//     [StudentController::class, 'displayStudent']
// );
// Route::get(
//     '/student/{studentid}',
//     [StudentController::class, 'getStudentbyid']
// );

// //Route from ProductController
// Route::get(
//     '/',
//     [ProductController::class, 'show']
// );
// Route::get(
//     '/product/{productid}',
//     [ProductController::class, 'getProductbyid']
// );

// //Route form CategoryController
// Route::get(
//     '/category',
//     [CategoryController::class, 'showCategory']
// );
// Route::get(
//     '/category/{categoryid}',
//     [CategoryController::class, 'getCategorybyid']
// );


Route::get('/', function () {
    return view('home');
});

Route::get('', [ProductController::class, 'create']);

Route::get('/product', [ProductController::class, 'create']);

Route::post('/product', [ProductController::class, 'store'])->name('product.store');

Route::get('/product/list', [ProductController::class, 'index'])->name('product.list');

Route::get('/product/{productid}/edit', [ProductController::class, 'edit'])->name('product.edit');

Route::put('/product/{productid}', [ProductController::class, 'update'])->name('product.update');

Route::get('/product/{productid}/delete', [ProductController::class, 'delete'])->name('product.delete');

Route::delete('/product/{productid}', [ProductController::class, 'destroy'])->name('product.destroy');

