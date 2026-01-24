<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TopUpController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use PHPUnit\Metadata\Group;

Route::prefix("/auth")->group(function() {

    Route::post('/register', [AuthController::class, "register"]);
    Route::post('/login', [AuthController::class, "login"]);
});

    Route::middleware(AuthMiddleware::class)->group(function(){
        Route::post('auth/logout', [AuthController::class, "logout"]);
        Route::post('top-ups', [TopUpController::class, "createTopUP"]);

        Route::middleware(AdminMiddleware::class)->group(function() {
            Route::post("top-ups/{id}", [TopUpController::class, "update"]);
        });

        Route::middleware(RoleMiddleware::class)->group(function(){
            Route::get("roles", [RoleController::class, "index"]);
            Route::post("createRole", [RoleController::class, "store"]);
            Route::get("role/{id}", [RoleController::class, "show"]);
            Route::post("role/{id}", [RoleController::class, "update"]);
            Route::delete("role/{id}", [RoleController::class, "destroy"]);
        });


});
