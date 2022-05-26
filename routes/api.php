<?php

use App\Http\Controllers\Api\NewOrderController;
use App\Http\Controllers\Api\OrderStatusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::post('/tokens/create', function (Request $request) {
//     $token = $request->user()->createToken($request->token_name);

//     return ['token' => $token->plainTextToken];
// });


Route::post('orders', NewOrderController::class)->middleware('api-auth');
Route::get('orders/{order_id}', OrderStatusController::class)->middleware('api-auth');
