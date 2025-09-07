<?php


use App\Http\Controllers\BoardController;
use App\Http\Controllers\ColumnController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('boards', BoardController::class);
    Route::apiResource('columns', ColumnController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('tasks', TaskController::class)->only(['store', 'update', 'destroy']);

// Получить доску с колонками и задачами
    Route::get('boards/{board}/full', function (\App\Models\Board $board) {
        return $board->load('columns.tasks');
    })->name('boards.full');

// Перемещение задачи (смена колонки/позиции)
    Route::post('tasks/{task}/move', function (\Illuminate\Http\Request $r, \App\Models\Task $task) {
        $task->update([
            'column_id' => $r->integer('column_id', $task->column_id),
            'position' => $r->integer('position', 0),
        ]);
        return $task->fresh('column');
    })->name('tasks.move');

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::delete('/tokens/current', [AuthController::class, 'revokeCurrentToken']);
});
