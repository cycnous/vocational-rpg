<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameLog extends Model
{
    use HasFactory;

    // 對應你最新的 game_logs 欄位
    protected $fillable = [
        'player_code',
        'week_number',
        'part_number',
        'commit_hash',
        'event_title',
        'chosen_option',
        'result_feedback',
        'code_power_delta',
        'san_delta',
        'liver_delta',
    ];

    /**
     * 關聯設定：每一筆日誌都屬於某一個玩家
     */
    public function player()
    {
        return $this->belongsTo(Player::class, 'player_code', 'player_code');
    }
}