<?php

use App\Http\Controllers\Employee\EmployeeProfileController;
use App\Http\Controllers\Employee\OrderController;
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

Route::get('/', function () {})->middleware(['auth'])->name('home');


Route::prefix('panel')->middleware(['auth', 'role:employee'])->name('employee.')->group(function() {

    Route::get('/', function () {
        return view('employee.dashboard', ['employee_id' => auth()->user()->id]);
    })->name('dashboard');

    Route::get('user/profile', [EmployeeProfileController::class, 'show'])->name('profile.show');

    Route::get('all-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

});




