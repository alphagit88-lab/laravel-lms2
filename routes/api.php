<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::controller(App\Http\Controllers\AuthController::class)->group(function () {
    Route::post('login', 'login');
    Route::post('logout', 'logout');
    Route::post('refresh', 'refresh');

});

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

//Route::middleware('auth:api')->post('customer/notes', [App\Http\Controllers\Dashboard\UsersController::class, 'add_cus_note']);

Route::get('categories', [App\Http\Controllers\Dashboard\CategorysController::class, 'get_categories']);
Route::get('channels', [App\Http\Controllers\Dashboard\ChannelsController::class, 'get_channels']);
Route::middleware('auth:api')->post('payment-receipt', [App\Http\Controllers\Dashboard\PaymentsController::class, 'payment_receipt']);
Route::middleware('auth:api')->post('play-log', [App\Http\Controllers\Dashboard\UsersController::class, 'add_play_log']);