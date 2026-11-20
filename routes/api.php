<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// --- 我們的專題遊戲 API 路由 ---
Route::post('/game/start', [GameController::class, 'start']);
Route::get('/game/event/{player_code}', [GameController::class, 'getCurrentEvent']);
Route::post('/game/choice', [GameController::class, 'makeChoice']);
Route::post('/game/leave', [GameController::class, 'takeHalfDayLeave']);