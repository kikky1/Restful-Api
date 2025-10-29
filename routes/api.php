<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('/post', PostController::class);

Route::prefix('/v1')->group( function (){
    Route::post('/register', [RegisterController::class, 'register']);
});