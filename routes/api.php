<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return 'pong';
});

Route::prefix('/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('/event')->group(function() {
        Route::post('/', [EventController::class, 'create'])->name('event.create');
        Route::get('/', [EventController::class, 'listUserEvents'])->name('event.list-user-events');
        Route::post('/savePermissions', [AuthController::class, 'savePermissionsByEvent'])->name('event.save-permissions');
    });
});
