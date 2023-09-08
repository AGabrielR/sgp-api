<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KnowledgeAreaController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return 'pong';
});

Route::prefix('/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('/event')->group(function() {
        Route::post('/', [EventController::class, 'create'])->name('event.create')->middleware('permission:events.create');
        Route::get('/', [EventController::class, 'listUserEvents'])->name('event.list-user-events');
        Route::post('/savePermissions', [AuthController::class, 'savePermissionsByEvent'])->name('event.save-permissions');
    });

    Route::prefix('/knowledgeArea')->group(function () {
        Route::get('/', [KnowledgeAreaController::class, 'list'])->name('knowledge-area.list')->middleware('permission:knowledge-areas.list');
        Route::post('/', [KnowledgeAreaController::class, 'create'])->name('knowledge-area.create')->middleware('permission:knowledge-areas.create');
        Route::post('/syncEvent', [KnowledgeAreaController::class, 'syncForEvent'])->name('knowledge-area.sync-event')->middleware('permission:events.update');
        Route::post('/syncUser', [KnowledgeAreaController::class, 'syncForOnlineUser'])->name('knowledge-area.sync-online-user');
        Route::put('/syncUser/{user_uuid}', [KnowledgeAreaController::class, 'syncForUser'])->name('knowledge-area.sync-user')->middleware('permission:users.update');
    });
});
