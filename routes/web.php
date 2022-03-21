<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['verified'])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/merchants', function(){
    return view('merchants');
})->name('merchants.index');

Route::get('/employees', function(){
    return view('employees');
})->name('employees.index');

Route::get('/product-groups', function(){
    return view('product-groups');
})->name('product-groups.index');

Route::get('/receipt-types', function(){
    return view('receipt-types');
})->name('receipt-types.index');

