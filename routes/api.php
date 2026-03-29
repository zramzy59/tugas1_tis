<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and will be assigned the
| "api" middleware group.
|
*/

Route::prefix('v1')->group(function () {
    Route::apiResource('products', ProductController::class);
});
