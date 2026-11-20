<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'player_code', // 記得將改名後的欄位加入白名單
        'player_name',
        'background_class',
        'current_week',
        'current_part',
        'phase',
        'code_power',
        'san_value',
        'liver_health',
        'attendance_hours',
        'emergency_rescue_count',
        'missed_milestones_count',
        'triggered_events',
        'status',
    ];

    // 1. 自動執行區：當透過 Player::create() 建立新資料時自動觸發
    protected static function booted(): void
    {
        static::creating(function (Player $player) {
            // 如果建立時沒有手動指定 player_code，就自動產生一組不重複的 6 碼
            if (empty($player->player_code)) {
                $player->player_code = self::generateUniqueCode();
            }
        });
    }

    // 2. 專屬的防呆隨機碼產生器（剔除 0, O, 1, I, l 等易混淆字元）
    public static function generateUniqueCode(int $length = 6): string
    {
        $pool = '23456789abcdefghjkmnpqrstuvwxyz';

        do {
            // 產生隨機碼
            $code = '';
            for ($i = 0; $i < $length; $i++) {
                $code .= $pool[random_int(0, strlen($pool) - 1)];
            }

            // 雙重防撞檢查：同時確認 players 表與 game_records 歷史表都沒有這個代號
            $existsInPlayers = self::where('player_code', $code)->exists();
            $existsInRecords = GameRecord::where('player_code', $code)->exists();
        } while ($existsInPlayers || $existsInRecords);

        return $code;
    }

    // 關聯設定：一個玩家擁有多筆遊戲日誌
    public function logs()
    {
        return $this->hasMany(GameLog::class, 'player_code', 'player_code');
    }
}
