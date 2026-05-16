<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sso'])->group(function () {
    Route::apiResource('orders', OrderController::class);
});
