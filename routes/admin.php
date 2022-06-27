<?php

use App\Http\Controllers\Admin\MerchantController;
use App\Http\Controllers\Admin\MerchantProductController;
use App\Http\Controllers\Admin\ProductGroupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MerchantEmployeeController;
use App\Http\Controllers\Admin\ReceiptTypeController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Models\Merchant;
use App\Models\User;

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

Route::prefix('admin')->middleware('auth', 'role:super_admin')->name('admin.')->group(function() {

    Route::get('/', function () {
        return view('admin.dashboard',
            [
                'merchants' => Merchant::select(['id', 'name'])->get(),
                'users' => User::select(['id', 'name'])->orderBy('name', 'asc')->get()
            ]);
    })->name('dashboard');

    Route::get('reports/costs', function() {
        return view('admin.reports.costs',
            [
                'merchants' => Merchant::select(['id', 'name'])->get(),
                'users' => User::select(['id', 'name'])->orderBy('name', 'asc')->get()
            ]
        );
    })->name('reports.costs');

    Route::get('/merchants', [MerchantController::class, 'index'])->name('merchants.index');
    Route::get('/merchants/{merchant}', [MerchantController::class, 'show'])->name('merchants.show');

    Route::get('/product-groups', [ProductGroupController::class, 'index'])->name('product-groups.index');
    Route::get('/product-groups/{product_group}', [ProductGroupController::class, 'show'])->name('product-groups.show');

    Route::post('update-merchant-products/{merchant}', [MerchantProductController::class, 'update'])->name('update-merchant-product');
    Route::post('update-merchant-employees/{merchant}', [MerchantEmployeeController::class, 'update'])->name('update-merchant-employees');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');

    Route::get('receipt-types', [ReceiptTypeController::class, 'index'])->name('receipt-types.index');

    Route::get('user/profile', [AdminProfileController::class, 'show'])->name('profile.show');

    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings/update', [SettingController::class, 'update'])->name('settings.update');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});




