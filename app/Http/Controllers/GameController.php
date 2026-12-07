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
            'liver_health'     => $config['liver_health'],     // 讀取設定檔的健康值
            'attendance_hours' => 0,                           // 請假時數
            'rescue_chances'   => 2,                           // 救援機會
            'current_week'     => 1,                           // 從第 1 週開始
            'current_part'     => 1,                           // 從第 1 part開始
            'triggered_events' => json_encode([]),             // 已觸發事件記錄
        ]);

        return response()->json([
            'success' => true,
            'message' => '遊戲開始！歡迎來到職訓局地獄。',
            'player' => $player
        ]);
    }

    /**
     * 2. 取得當前週數與 Part 的事件（支援一週雙事件、主線鎖定與身分過濾）[cite: 2]
     */
    public function getCurrentEvent(Request $request, $player_code)
    {
        $player = Player::where('player_code', $player_code)->firstOrFail();
        $currentWeek = $player->current_week;
        $currentPart = $player->current_part ?? 1; // 預設防呆為 Part 1

        $event = null;
        // 1. 如果玩家已經有當週當 Part 鎖定的事件，直接抓出來，避免 F5 重抽
        if ($player->current_event_id) {
            $event = Event::with('options')->find($player->current_event_id);
        }

        // 2. 如果沒有，才進行主線、救援、隱藏招募或隨機池抽選
        if (!$event) {
            // Part 2 的特殊規則：固定主線檢查 (Part 1 第 1 週，Part 2 第 6、12 週)
            if (($currentPart === 1 && in_array($currentWeek, [1], true)) || ($currentPart === 2 && in_array($currentWeek, [6, 12], true))) {
                $event = Event::where('event_type', 'main')
                    ->where('trigger_week', $currentWeek)
                    ->with('options')
                    ->first();
            }

            // 若非主線，則進行救援、隱藏事件或一般隨機池抽選
            if (!$event) {
                // 💡 統一在這裡解析一次已觸發過的事件紀錄
                $triggered = json_decode($player->triggered_events ?? '[]', true);

                $phase = match (true) {
                    $currentWeek <= 4 => 'early',
                    $currentWeek <= 9 => 'midterm',
                    default           => 'late',
                };

                // Part 1 額外救援檢查：若理智或健康小於 30 且還有救援次數
                if ($currentPart === 1 && $currentWeek <= 11 && ($player->san_value < 30 || $player->liver_health < 30) && ($player->rescue_chances ?? 2) > 0) {
                    $event = Event::where('event_type', 'rescue')->with('options')->first();
                }

                // Part 2 的隱藏事件檢查（發生在第 8 ~ 11 週的中後期空檔）
                if (!$event && $currentPart === 2 && $currentWeek >= 8 && $currentWeek <= 11) {
                    $secretEnding = Ending::where('trigger_type', 'event')
                        ->where('record_code', 'secret')
                        ->first();

                    if ($secretEnding) {
                        $conditions = $secretEnding->conditions ?? [];

                        // 動態檢查玩家數值是否達標
                        $isQualified =
                            $player->code_power >= ($conditions['min_code_power'] ?? 0) &&
                            $player->san_value >= ($conditions['min_san'] ?? 0);

                        $secretEventId = 4; // 隱藏事件在 events 表中的 ID

                        if ($isQualified && !in_array($secretEventId, $triggered) && rand(1, 100) <= 35) {
                            $event = Event::where('event_type', 'secret')
                                ->with('options')
                                ->first();
                        }
                    }
                }

                // 若以上皆無，抽一般隨機事件
                if (!$event) {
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
            'part' => $currentPart,
            'event' => $event,
            'player' => $player
        ]);
    }

    /**
     * 3. 玩家做出選擇（支援 Part 1 / Part 2 推進機制）
     */
    public function makeChoice(Request $request)
    {
        $playerCode = $request->input('player_code');
        $optionId = $request->input('option_id');

        $player = Player::where('player_code', $playerCode)->firstOrFail();
        logger("【makeChoice 玩家當前狀態】", $player->toArray());

        $option = EventOption::with('event')->findOrFail($optionId);
        $event = $option->event;

        // 如果是救援事件，先檢查剩餘救援次數，避免在無法救援時誤寫紀錄
        if ($event && $event->event_type === 'rescue' && $player->rescue_chances <= 0) {
            return response()->json([
                'success' => false,
                'message' => '你的救援次數已經用完啦！'
            ], 422);
        }

        $triggered = json_decode($player->triggered_events ?? '[]', true);
        if (!is_array($triggered)) {
            $triggered = [];
        }
        if ($option->event_id && !in_array($option->event_id, $triggered)) {
            $triggered[] = $option->event_id;
            $player->triggered_events = json_encode($triggered);
        }

        $commitHash = Str::lower(Str::random(6));

        // 在數值與階段被推進之前，先記下玩家「當下」所在的週數與 Part
        $currentLogWeek = $player->current_week;
        $currentLogPart = $player->current_part ?? 1;
        $eventTitle = $event->title ?? '日常衝刺事件';

        // 建立 Git 紀錄 (game_logs)
        $log = GameLog::create([
            'player_code' => $player->player_code,
            'week_number' => $currentLogWeek,
            'part_number' => $currentLogPart,
            'commit_hash' => $commitHash,
            'event_title' => $eventTitle,
            'chosen_option' => $option->content,
            'result_feedback' => $option->result_text,
            'code_power_delta' => $option->code_power_change,
            'san_delta' => $option->san_change,
            'liver_delta' => $option->liver_change,
        ]);

        // 統一組裝 latest_log，讓一般推進與達成結局都能回傳最後一步紀錄
        $latestLog = [
            'id' => $log->id,
            'commit_hash' => $commitHash,
            'week_number' => $currentLogWeek,
            'part_number' => $currentLogPart,
            'event_title' => $eventTitle,
            'chosen_option' => $option->content,
            'result_feedback' => $option->result_text,
            'code_power_delta' => $option->code_power_change,
            'san_delta' => $option->san_change,
            'liver_delta' => $option->liver_change,
        ];

        // 套用數值變化
        $player->code_power = max(0, $player->code_power + $option->code_power_change);
        $player->san_value = max(0, min(100, $player->san_value + $option->san_change));
        $player->liver_health = max(0, min(100, $player->liver_health + $option->liver_change));
        $player->attendance_hours += abs($option->attendance_delta ?? 0);

        // 扣除救援次數
        if ($event && $event->event_type === 'rescue') {
            $player->rescue_chances -= 1;
            logger("玩家 {$player->player_code} 使用了一次救援，剩餘救援次數: {$player->rescue_chances}");
        }

        // 檢查這是不是隱藏招募事件（event_type === 'secret'），且玩家選擇「接受提前招募」
        if ($event && in_array($event->event_type, ['secret']) && str_contains($option->content, '接受提前招募')) {
            $secretEnding = Ending::where('record_code', 'secret')->first();

            if ($secretEnding) {
                $record = GameRecord::create([
                    'player_code' => $player->player_code,
                    'player_name' => $player->player_name,
                    'background_class' => $player->background_class,
                    'final_week' => min(12, $player->current_week),
                    'final_code_power' => $player->code_power,
                    'final_san_value' => $player->san_value,
                    'final_liver_health' => $player->liver_health,
                    'attendance_hours' => $player->attendance_hours,
                    'ending_id' => $secretEnding->id,
                    'finished_at' => now(),
                ]);

                $player->delete();

                return response()->json([
                    'success' => true,
                    'game_over' => true,
                    'result_text' => $option->result_text,
                    'latest_log' => $latestLog,
                    'record' => $record,
                    'ending' => [
                        'id' => $secretEnding->id,
                        'title' => $secretEnding->title,
                        'description' => $secretEnding->description,
                    ]
                ]);
            }
        }

        // 透過資料驅動引擎檢查是否觸發結局
        $ending = $this->checkEnding($player);

        if ($ending !== null) {
            $record = GameRecord::create([
                'player_code' => $player->player_code,
                'player_name' => $player->player_name,
                'background_class' => $player->background_class,
                'final_week' => min(12, $player->current_week),
                'final_code_power' => $player->code_power,
                'final_san_value' => $player->san_value,
                'final_liver_health' => $player->liver_health,
                'attendance_hours' => $player->attendance_hours,
                'ending_id' => $ending->id,
                'finished_at' => now(),
            ]);

            $player->delete();

            return response()->json([
                'success' => true,
                'game_over' => true,
                'result_text' => $option->result_text,
                'latest_log' => $latestLog,
                'record' => $record,
                'ending' => [
                    'id' => $ending->id,
                    'title' => $ending->title,
                    'description' => $ending->description,
                ]
            ]);
        }

        // 未達成結局：推進 Part / Week
        if ($player->current_part === 1) {
            $player->current_part = 2;
            $player->current_event_id = null;
        } else {
            $player->current_part = 1;
            $player->current_week += 1;
            $player->current_event_id = null;
        }

        $player->save();
        logger("【makeChoice 結算後的玩家最新狀態】", $player->toArray());

        return response()->json([
            'success' => true,
            'game_over' => false,
            'result_text' => $option->result_text,
            'player' => $player,
            'latest_log' => $latestLog,
        ]);
    }

    /**
     * 4. 常駐請半天假 API (Part 1 請假則進 Part 2；Part 2 請假則進入下一週 Part 1)
     */
    public function takeHalfDayLeave(Request $request)
    {
        $playerCode = $request->input('player_code');
        $player = Player::where('player_code', $playerCode)->firstOrFail();

        // 檢查是否為關鍵主線週
        $isMainWeek = ($player->current_week === 1 && $player->current_part === 1) ||
            (in_array($player->current_week, [6, 12], true) && $player->current_part === 2);

        if ($isMainWeek) {
            return response()->json([
                'success' => false,
                'message' => '這週是關鍵的主線評量/開訓時刻，班導盯得很緊，無法申請半天假！'
            ], 422);
        }

        $commitHash = Str::lower(Str::random(6));
        $currentWeek = $player->current_week;
        $currentPart = $player->current_part;

        // 1. 套用請假數值：San +5, Liver +5, Code -3, 時數 +4hr
        $player->san_value = min(100, $player->san_value + 5);
        $player->liver_health = min(100, $player->liver_health + 5);
        $player->attendance_hours += 4;

        // 2. 推進週數 / Part 邏輯
        if ($currentPart === 1) {
            $player->current_part = 2;
            $player->current_event_id = null;
        } else {
            $player->current_week += 1;
            $player->current_part = 1;
            $player->current_event_id = null;
        }

        // 3. 先存檔更新後的狀態
        $player->save();

        // 4. 寫入 GameLog
        GameLog::create([
            'player_code' => $player->player_code,
            'week_number' => $currentWeek,
            'part_number' => $currentPart,
            'commit_hash' => $commitHash,
            'event_title' => '申請半天假',
            'chosen_option' => "💤 於 W{$currentWeek}-P{$currentPart} 申請半天假調整狀態",
            'result_feedback' => '請假半天好好休息，理智與體力稍微回血，但累積了 4 小時出勤異常。',
            'code_power_delta' => 0,
            'san_delta' => 10,
            'liver_delta' => 8,
        ]);

        // 呼叫共用的 checkEnding 檢查！
        $ending = $this->checkEnding($player);
        if ($ending) {
            $record = GameRecord::create([
                'player_code' => $player->player_code,
                'player_name' => $player->player_name,
                'background_class' => $player->background_class,
                'final_week' => $player->current_week,
                'final_code_power' => $player->code_power,
                'final_san_value' => $player->san_value,
                'final_liver_health' => $player->liver_health,
                'attendance_hours' => $player->attendance_hours,
                'ending_id' => $ending->id,
                'finished_at' => now(),
            ]);

            // 抓到結局後刪除玩家角色
            $player->delete();

            return response()->json([
                'success' => true,
                'game_over' => true,
                'record' => $record,
                'ending' => [
                    'id' => $ending->id,
                    'title' => $ending->title,
                    'description' => $ending->description,
                ]
            ]);
        }

        // 6. 如果沒有觸發結局，正常回傳結果
        return response()->json([
            'success' => true,
            'game_over' => false,
            'result_text' => $currentPart === 1 ? '請假半天成功！下午準時回教室報到繼續 Part 2。' : '請假半天成功！提早收工回家，進入下一週。',
            'player' => $player,
            'latest_log' => [
                'commit_hash' => $commitHash,
                'week_number' => $currentWeek,
                'part_number' => $currentPart,
                'event_title' => '申請半天假',
                'chosen_option' => '💤 申請半天假',
                'code_power_delta' => 0,
                'san_delta' => 10,
                'liver_delta' => 8,
            ]
        ]);
    }

    public function codex()
    {
        // 1. 生存排行榜資料 (前 20 名)
        $topPlayers = GameRecord::with('ending')
            ->orderBy('final_code_power', 'desc')      // 第 1 優先：程式力最高
            ->orderBy('final_liver_health', 'desc')    // 第 2 優先：同分時，健康值高者優先
            ->orderBy('final_san_value', 'desc')       // 第 3 優先：再同分，理智值高者優先
            ->orderBy('attendance_hours', 'asc')       // 第 4 優先：再同分，請假時數少者優先
            ->orderBy('finished_at', 'asc')            // 第 5 優先：全同分時，越早達成者優先
            ->take(20)
            ->get();

        // 2. 全站冒險統計與平均存活週數
        $totalGames = GameRecord::count();
        $avgRaw = GameRecord::avg('final_week');
        $avgSurvivalWeeks = $avgRaw !== null ? round((float) $avgRaw, 1) : 0.0;

        // 3. 結局資料與達成統計
        $endings = Ending::all()->map(function ($ending) use ($totalGames) {
            $count = GameRecord::where('ending_id', $ending->id)->count();
            $ending->achievement_rate = $totalGames > 0 ? round(($count / $totalGames) * 100, 1) : 0;
            $ending->total_achieved = $count;
            return $ending;
        });

        // 4. 事件與分類／階段統計
        $events = Event::with('options')->get();

        $categoryCounts = $events->groupBy('event_type')->map->count();
        $phaseCounts = $events->where('event_type', 'random')->groupBy('phase')->map->count();

        return view('codex', compact(
            'topPlayers',
            'totalGames',
            'avgSurvivalWeeks',
            'endings',
            'events',
            'categoryCounts',
            'phaseCounts'
        ));
    }

    /**
     * 檢查是否達成自動判定型結局（排除事件觸發型隱藏結局）
     */
    private function checkEnding($player)
    {
        // 判斷是否已經走完第 12 週的第 2 個事件（current_week == 12 且 current_part >= 2，或已經超過第 12 週）
        $currentWeek = (int) $player->current_week;
        $currentPart = (int) ($player->current_part ?? 1);
        $finishedAllWeeks = ($currentWeek > 12) || ($currentWeek === 12 && $currentPart >= 2);

        // 壞結局代碼（即使還沒到第 12 週 Part 2，只要達標就立即觸發）
        $badEndingCodes = ['bad_liver', 'bad_san', 'bad_attendance'];

        $endings = Ending::where('trigger_type', 'automatic')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($endings as $ending) {
            // 若不是壞結局，但還沒走完第 12 週第 2 個事件，就先不判定通關結局
            if (!in_array($ending->record_code, $badEndingCodes, true) && !$finishedAllWeeks) {
                continue;
            }

            $conditions = $ending->conditions ?? [];
            $isMatched = true;

            // 1. 週數區間
            if (isset($conditions['min_week']) && $currentWeek < (int) $conditions['min_week']) {
                $isMatched = false;
            }
            if (isset($conditions['max_week']) && $currentWeek > (int) $conditions['max_week']) {
                $isMatched = false;
            }

            // 2. 程式力區間
            if (isset($conditions['min_code_power']) && $player->code_power < $conditions['min_code_power']) {
                $isMatched = false;
            }
            if (isset($conditions['max_code_power']) && $player->code_power > $conditions['max_code_power']) {
                $isMatched = false;
            }

            // 3. 理智值區間
            if (isset($conditions['min_san']) && $player->san_value < $conditions['min_san']) {
                $isMatched = false;
            }
            if (isset($conditions['max_san']) && $player->san_value > $conditions['max_san']) {
                $isMatched = false;
            }

            // 4. 健康值上限（爆肝判定：<= 0）
            if (isset($conditions['max_liver']) && $player->liver_health > $conditions['max_liver']) {
                $isMatched = false;
            }

            // 5. 出勤紅線判定
            if (isset($conditions['max_attendance_score']) && $player->attendance_hours < $conditions['max_attendance_score']) {
                $isMatched = false;
            }

            logger("檢查結局: {$ending->record_code} | isMatched: " . ($isMatched ? 'true' : 'false') . " | 週數: {$currentWeek} | Part: {$currentPart}");

            if ($isMatched) {
                return $ending;
            }
        }

        return null;
    }
}
