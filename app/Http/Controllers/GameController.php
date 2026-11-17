<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
use App\Models\Event;
use App\Models\EventOption;
use App\Models\Ending;
use App\Models\GameRecord;
use App\Models\GameLog;
use Illuminate\Support\Str;

class GameController extends Controller
{
    /**
     * 顯示首頁 / 創角畫面
     */
    public function welcome()
    {
        // 💡 貼心小技巧：
        // 如果你未來想做「自動讀檔」，可以在這裡檢查如果玩家瀏覽器有記錄 code，
        // 就可以直接 redirect()->to('/game/' . $code)，不用每次都重新創角！

        return view('welcome');
    }

    /**
     * 顯示遊戲主畫面
     */
    public function index($player_code)
    {
        // 用 6 碼隨機碼找出玩家，找不到就回傳 404
        $player = Player::where('player_code', $player_code)->firstOrFail();

        return view('game', compact('player'));
    }

    /**
     * 1. 初始化新遊戲
     */
    public function start(Request $request)
    {
        // 1. 取得前端傳來的身分代號，若沒傳則預設為 graduate
        $bgKey = $request->input('background_class', 'graduate');

        // 2. 從 config/game.php 讀取該身分對應的數值設定
        $config = config("game.backgrounds.{$bgKey}", config('game.backgrounds.graduate'));

        // 3. 建立一筆新玩家資料，將設定檔的數值動態代入
        $player = Player::create([
            'player_name'      => $request->input('name', '匿名工程師'),
            'background_class' => $bgKey,
            'code_power'       => $config['code_power'],       // 讀取設定檔的程式力
            'san_value'        => $config['san_value'],        // 讀取設定檔的理智值
            'liver_health'     => $config['liver_health'],     // 讀取設定檔的肝指數
            'attendance_hours' => $config['attendance_hours'], // 讀取設定檔的出勤額度
            'rescue_chances'   => 2,                           // 救援機會
            'current_week'     => 1,                           // 從第 1 週開始
            'triggered_events' => json_encode([]),             // 已觸發事件記錄
        ]);

        return response()->json([
            'success' => true,
            'message' => '遊戲開始！歡迎來到職訓局地獄。',
            'player' => $player
        ]);
    }

    /**
     * 2. 取得當前週數的事件（支援主線鎖定、三階段隨機池與身分專屬選項過濾）
     */
    public function getCurrentEvent(Request $request, $player_code)
    {
        $player = Player::where('player_code', $player_code)->firstOrFail();
        $currentWeek = $player->current_week;

        $event = null;
        // 1. 如果玩家已經有當週鎖定的事件，直接抓出來，避免 F5 重抽
        if ($player->current_event_id) {
            $event = Event::with('options')->find($player->current_event_id);
        }

        // 2. 如果沒有，才進行主線或隨機池抽選
        if (!$event) {
            $event = Event::where('event_type', 'main')
                ->where('trigger_week', $currentWeek)
                ->with('options')
                ->first();

            if (!$event) {
                $triggered = json_decode($player->triggered_events ?? '[]', true);
                $phase = 'early';
                if ($currentWeek >= 5 && $currentWeek <= 9) {
                    $phase = 'midterm';
                } elseif ($currentWeek >= 10) {
                    $phase = 'late';
                }

                $event = Event::where('event_type', 'random')
                    ->where('phase', $phase)
                    ->whereNotIn('id', $triggered)
                    ->with('options')
                    ->inRandomOrder()
                    ->first();

                if (!$event) {
                    $event = Event::where('event_type', 'random')
                        ->where('phase', $phase)
                        ->with('options')
                        ->inRandomOrder()
                        ->first();
                }
            }

            // 將抽到的事件 ID 記錄在玩家身上
            if ($event) {
                $player->current_event_id = $event->id;
                $player->save();
            }
        }

        // 身分專屬選項過濾
        if ($event && $event->options) {
            $filteredOptions = $event->options->filter(function ($option) use ($player) {
                return is_null($option->required_class) || $option->required_class === $player->background_class;
            });
            $event->setRelation('options', $filteredOptions->values());
        }

        return response()->json([
            'success' => true,
            'week' => $currentWeek,
            'event' => $event,
            'player' => $player
        ]);
    }

    /**
     * 3. 玩家做出選擇
     */
    public function makeChoice(Request $request)
    {
        $playerCode = $request->input('player_code');
        $optionId = $request->input('option_id');

        $player = Player::where('player_code', $playerCode)->firstOrFail();
        // 確保把關聯的 event 一起載入，以便取得 event_id 與 title
        $option = EventOption::with('event')->findOrFail($optionId);

        // 1. 【新增】將當前事件 ID 記錄到已觸發事件中（避免隨機事件重複抽到）
        $triggered = json_decode($player->triggered_events ?? '[]', true);
        if ($option->event_id && !in_array($option->event_id, $triggered)) {
            $triggered[] = $option->event_id;
            $player->triggered_events = json_encode($triggered);
        }

        // 2. 建立 Git 紀錄 (game_logs)
        $commitHash = Str::lower(Str::random(6)); // 產生隨機 6 碼如 f4c2e1

        GameLog::create([
            'player_id' => $player->id,
            'week_number' => $player->current_week,
            'commit_hash' => $commitHash,
            'event_title' => $option->event->title ?? '日常衝刺事件',
            'chosen_option' => $option->content,
            'result_feedback' => $option->result_text,
            'code_power_delta' => $option->code_power_change,
            'san_delta' => $option->san_change,
            'liver_delta' => $option->liver_change,
        ]);

        // 3. 套用數值變化 (理智與肝限制 0~100)
        $player->code_power += $option->code_power_change;
        $player->san_value = max(0, min(100, $player->san_value + $option->san_change));
        $player->liver_health = max(0, min(100, $player->liver_health + $option->liver_change));
        $player->attendance_hours += abs($option->attendance_delta ?? 0);

        $endingId = null;

        // 4. 優先判斷中途淘汰條件 (Bad Endings)
        if ($player->liver_health <= 0) {
            $endingId = 5; // 5: bad_liver
        } elseif ($player->san_value <= 0) {
            $endingId = 6; // 6: bad_san
        } elseif ($player->attendance_hours > 48) {
            $endingId = 7; // 7: bad_attendance
        } else {
            // 5. 推進週數
            $player->current_week += 1;
            $player->current_event_id = null;

            // 6. 判斷第 12 週結訓結局 (True / Normal Endings)
            if ($player->current_week > 12) {
                if ($player->code_power >= 80) {
                    $endingId = 2; // 2: 頂尖全端工程師
                } else {
                    $endingId = 3; // 3: 平安結訓的轉職新星
                }
            }
        }

        // 7. 若觸發任何結局，執行歸檔並刪除現行玩家
        if ($endingId !== null) {
            $ending = Ending::find($endingId);

            $record = GameRecord::create([
                'player_code' => $player->player_code,
                'player_name' => $player->player_name,
                'background_class' => $player->background_class,
                'final_week' => min(12, $player->current_week),
                'final_code_power' => $player->code_power,
                'final_san_value' => $player->san_value,
                'final_liver_health' => $player->liver_health,
                'attendance_hours' => $player->attendance_hours,
                'ending_id' => $endingId,
                'finished_at' => now(),
            ]);

            $player->delete();

            return response()->json([
                'success' => true,
                'game_over' => true,
                'record' => $record,
                'ending' => [
                    'id' => $endingId,
                    'title' => $ending ? $ending->title : "結局 #{$endingId}",
                    'description' => $ending ? $ending->description : '你的職訓局冒險畫下了句點。',
                ]
            ]);
        }

        // 尚未結束，儲存玩家狀態（包含更新後的週數與 triggered_events）
        $player->save();

        return response()->json([
            'success' => true,
            'game_over' => false,
            'result_text' => $option->result_text,
            'player' => $player,
            'latest_log' => [
                'commit_hash' => $commitHash,
                'week_number' => $player->current_week,
                'event_title' => $option->event->title ?? '日常衝刺事件',
                'chosen_option' => $option->content,
                'code_power_delta' => $option->code_power_change,
                'san_delta' => $option->san_change,
                'liver_delta' => $option->liver_change,
            ]
        ]);
    }

    public function codex()
    {
        // 1. 生存排行榜資料 (前 10 名)
        $topPlayers = GameRecord::with('ending')
            ->orderByDesc('final_week')
            ->orderByDesc('final_code_power')
            ->limit(10)
            ->get();

        // 2. 圖鑑與結局統計資料
        $totalGames = GameRecord::count();

        $endings = Ending::all()->map(function ($ending) use ($totalGames) {
            $count = GameRecord::where('ending_id', $ending->id)->count();
            $ending->achievement_rate = $totalGames > 0 ? round(($count / $totalGames) * 100, 1) : 0;
            $ending->total_achieved = $count;
            return $ending;
        });

        $events = Event::with('options')->get();

        // 回傳同一個視圖
        return view('codex', compact('topPlayers', 'totalGames', 'endings', 'events'));
    }
}
