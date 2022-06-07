<?php

use App\Http\Controllers\Employee\EmployeeProfileController;
use App\Http\Controllers\Employee\OrderController;
use App\Models\User;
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

Route::get('/', function() {
    return redirect()->route('login');
});

Route::get('/redirect', function() {
    if (!auth()->check()) {
        return redirect('login');
    }
    $role = Auth::user()->role;
    switch ($role) {
        case User::ROLES['EMPLOYEE']:
        case User::ROLES['MANAGER']:
            return redirect()->route('employee.dashboard');
            break;
        case User::ROLES['SUPER_ADMIN']:
            return redirect()->route('admin.dashboard');
            break;
        default:
            return redirect()->route('login');
            break;
    }
});


Route::prefix('panel')->middleware(['auth', 'role:employee'])->name('employee.')->group(function() {

    Route::get('/', function () {
        return view('employee.dashboard', ['employee_id' => auth()->user()->id]);
    })->name('dashboard');

    Route::get('user/profile', [EmployeeProfileController::class, 'show'])->name('profile.show');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('reports', function() {
        return view('employee.reports');
    })->name('reports');

});




