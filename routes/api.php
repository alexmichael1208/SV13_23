<?php

use App\Http\Controllers\EmployeeController;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(ApiKeyMiddleware::class)->group(function () {
    Route::apiResource('employees', EmployeeController::class);
});
