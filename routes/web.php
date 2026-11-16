<?php

use App\Http\Controllers\GameController;
use App\Models\GameRecord;
use Illuminate\Support\Facades\Route;

// 1. 根目錄：顯示角色創立頁面
Route::get('/', [GameController::class, 'welcome']);

// 2. 遊戲主畫面：接收玩家 6碼隨機碼
Route::get('/game/{player_code}', [GameController::class, 'index']);

// 3. 顯示遊戲結算畫面
Route::get('/game/result/{player_code}', function ($player_code) {
    // 從歷史紀錄表中尋找該玩家的結算資料
    $record = GameRecord::where('player_code', $player_code)->firstOrFail();
    // 透過 Eloquent 關聯取得結局資料
    $ending = $record->ending; 
    
    return view('game_result', compact('record', 'ending'));
})->name('game.result');

Route::get('/codex', [GameController::class, 'codex'])->name('game.codex');
