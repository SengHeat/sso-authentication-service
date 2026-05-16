<?php

use App\Http\Controllers\SSOCallbackController;
use Illuminate\Support\Facades\Route;

//Route::get('/', fn () => response()->json(['service' => 'auth-service', 'status' => 'ok']));

// SSO OAuth2 routes (disable package auto-registration via config/sso.php)
Route::prefix('sso')->name('sso.')->group(function () {
    Route::get('/{provider}/redirect', [SSOCallbackController::class, 'redirect'])->name('redirect');
    Route::get('/{provider}/callback', [SSOCallbackController::class, 'callback'])->name('callback');
});
