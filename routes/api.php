<?php

use App\Http\Controllers\Api\CarRentalController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\TourPackageController;
use App\Http\Controllers\Website\OrderController;
use App\Http\Controllers\SuggestionsController;
use App\Http\Middleware\AuthenticateToken;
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

Route::get('/', fn () => ['app_name']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// general purpose
Route::get('/roles', [RoleController::class, 'index'])->name('api.role.index');
Route::get('/customers', [CustomerController::class, 'index'])->name('api.customer.index');
Route::get('/suggestions', 'SuggestionsController@index');
Route::get('/car-rentals', [CarRentalController::class, 'index'])->name('api.car-rentals.index');
Route::get('/tour-packages', [TourPackageController::class, 'index'])->name('api.tour-packages.index');
Route::get('/suggestions', [SuggestionsController::class, 'index']);

// for payment midtrans
Route::put('/carts/process-payment/{order}', [OrderController::class, 'payment_update'])->name('api.order.update');
Route::post('/midtrans/notification-payment', [OrderController::class, 'payment_notification'])->name('api.notification.payment');
