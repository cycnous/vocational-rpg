<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEndingController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminRecordController;
use App\Http\Controllers\GameController;
use App\Models\GameLog;
use App\Models\GameRecord;
use App\Models\Player;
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

    $logs = GameLog::where('player_code', $player_code)->orderBy('created_at', 'asc')->get();

    // 記得把 'logs' 放進 compact，前端的 @if(isset($logs)) 就能直接吃到了！
    return view('game_result', compact('record', 'ending', 'logs'));
})->name('game.result');

Route::get('/codex', [GameController::class, 'codex'])->name('game.codex');

Route::prefix('admin')->name('admin.')->group(function () {
    // 1. 後台儀表板（數據總覽：總遊玩人次、各結局達成率、題庫健康度）
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // 2. 事件與選項管理（含軟刪除還原功能）
    Route::resource('events', AdminEventController::class);
    Route::post('events/{id}/restore', [AdminEventController::class, 'restore'])->name('events.restore');

    // 3. 結局設定管理（檢視與編輯條件門檻）
    Route::resource('endings', AdminEndingController::class)->only(['index', 'edit', 'update']);

    // 4. 玩家紀錄唯讀檢視（進行中玩家 & 歷史破關紀錄）
    Route::get('records', [AdminRecordController::class, 'index'])->name('records.index');
    Route::get('records/{player_code}', [AdminRecordController::class, 'show'])->name('records.show'); // 檢視單一玩家 Git Commit 歷程
});
