<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KnowledgeAreaController;
use App\Http\Controllers\ProjectCategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectTeachingLevelController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return 'pong';
});

Route::post('/sign-up', [AuthController::class, 'signUp'])->name('auth.sign-up');
Route::get('/knowledgeArea', [KnowledgeAreaController::class, 'list'])->name('knowledge-area.list');

Route::prefix('/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/resetPass', [AuthController::class, 'resetPassword'])->name('auth.reset-password');
    Route::post('/changePassword', [AuthController::class, 'changeUserPassword'])->name('auth.change-password');
});

Route::middleware('auth:api')->group(function () {
    Route::prefix('/event')->group(function() {
        Route::post('/', [EventController::class, 'create'])->name('event.create')->middleware('permission:events.create');
        Route::get('/', [EventController::class, 'listUserEvents'])->name('event.list-user-events');
        Route::post('/savePermissions', [AuthController::class, 'savePermissionsByEvent'])->name('event.save-permissions');
        Route::put('/{uuid}', [EventController::class, 'update'])->name('event.update')->middleware('permission:events.update');
    });

    Route::prefix('/knowledgeArea')->group(function () {
        Route::post('/', [KnowledgeAreaController::class, 'create'])->name('knowledge-area.create')->middleware('permission:knowledge-areas.create');
        Route::post('/syncEvent', [KnowledgeAreaController::class, 'syncForEvent'])->name('knowledge-area.sync-event')->middleware('permission:events.update');
        Route::post('/syncUser', [KnowledgeAreaController::class, 'syncForOnlineUser'])->name('knowledge-area.sync-online-user');
        Route::put('/syncUser/{user_uuid}', [KnowledgeAreaController::class, 'syncForUser'])->name('knowledge-area.sync-user')->middleware('permission:users.update');
    });

    Route::prefix('/project')->group(function () {
        Route::get('/', [ProjectController::class, 'listProjects'])->name('project.list')->middleware('permission:evaluations.create');
        Route::post('/', [ProjectController::class, 'create'])->name('project.create')->middleware('permission:projects.create');
        Route::post('/startsEvaluation', [ProjectController::class, 'startsEvaluation'])->name('project.starts-evaluation')->middleware('permission:evaluations.create');
        Route::get('/evaluationStarted', [ProjectController::class, 'listEvaluationStarted'])->name('project.list-started-evaluation')->middleware('permission:evaluations.create');
        Route::prefix('/teachingLevel')->group(function () {
            Route::get('/', [ProjectTeachingLevelController::class, 'list'])->name('project-teaching-level.list');
        });
        Route::prefix('/category')->group(function () {
            Route::get('/', [ProjectCategoryController::class, 'list'])->name('project-category.list');
        });
        Route::get('/{project_uuid}', [ProjectController::class, 'showProject'])->name('project.show')->middleware('permission:evaluations.create');
        Route::put('/{project_uuid}', [ProjectController::class, 'update'])->name('project.update')->middleware('permission:projects.create');
    });

    Route::prefix('/evaluation')->group(function () {
        Route::post('/', [EvaluationController::class, 'create'])->name('evaluation.create')->middleware('permission:evaluations.create');
        Route::put('/changeStatus', [EvaluationController::class, 'changeStatus'])->name('evaluation.change-status')->middleware('permission:evaluations.inactivate');
    });

    Route::prefix('/report')->group(function () {
        Route::get('/exportRanking', [ProjectController::class, 'exportRanking'])->name('report.export-ranking')->middleware('permission:reports.access');
        Route::get('/exportEvaluators', [ProjectController::class, 'exportEvaluators'])->name('report.export-evaluators')->middleware('permission:reports.access');
        Route::get('/exportBasicInfo', [ProjectController::class, 'exportBasicInfo'])->name('report.export-basic-info')->middleware('permission:reports.access');
    });

    Route::prefix('/user')->group(function () {
        Route::get('/', [UserController::class, 'listUsers'])->name('user.list')->middleware('permission:users.list');
        Route::post('/createEvaluator', [UserController::class, 'createEvaluator'])->name('user.create-evaluator')->middleware('permission:users.create');
        Route::post('/changePassword', [AuthController::class, 'changeOnlineUserPassword'])->name('user.change-own-password');
        Route::get('/{uuid}', [UserController::class, 'verifyUserByUuid'])->name('user.show')->middleware('permission:users.list');
        Route::put('/{uuid}', [UserController::class, 'editUserInfo'])->name('user.edit-user-info')->middleware('permission:users.update');
    });
});
