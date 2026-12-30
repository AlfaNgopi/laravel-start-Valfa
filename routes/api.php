<?php

use App\Http\Controllers\Api\AuthApi;
use App\Http\Controllers\Api\ExampleApi;
use App\Http\Controllers\Api\UserApi;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApi::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApi::class, 'logout']);
    Route::get('/me', [UserApi::class, 'me']);
    Route::apiResource('users', UserApi::class)
        ->names('api.users')
        ->middleware('role:admin');
    Route::apiResource('examples', ExampleApi::class)
        ->names('api.examples');
});
