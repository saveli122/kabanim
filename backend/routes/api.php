<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});


Route::post('/login', [AuthController::class, 'login']);
Route::post('/tokens/create', [AuthController::class, 'issueToken']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/tokens/current', [AuthController::class, 'revokeCurrentToken']);

});
